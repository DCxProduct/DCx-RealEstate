const {test}=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const vm=require('node:vm');
const source=fs.readFileSync(path.join(__dirname,'../public/main/js/wishlist.js'),'utf8');

function page({saved=false,fetchReply,withToastr=false}={}) {
    const events={},requests=[],timers=new Map();let nextTimer=0,loginShown=0;
    const alerts=[];
    const feedback={dataset:{},hidden:true,textContent:''};
    const makeForm=(action,initial=saved)=>{
        const attributes={'aria-pressed':String(initial)},classes=new Set(initial?['is-saved']:[]);
        const icon={attributes:{fill:initial?'currentColor':'none'},setAttribute(k,v){this.attributes[k]=v;}};
        const button={disabled:false,attributes,classList:{toggle(key,value){value?classes.add(key):classes.delete(key);}},setAttribute(k,v){attributes[k]=v;},querySelector:()=>icon};
        const input={value:initial?'0':'1'};
        return {action,input,button,icon,classes,dataset:{addLabel:'Add',removeLabel:'Remove',error:'Try again',loginRequired:'Log in',expired:'Session expired',unavailable:'Unavailable'},
            matches:selector=>selector==='form.wishlist-save-form',querySelector:selector=>selector==='[name="saved"]'?input:button,
            submit(){throw new Error('Must not navigate or submit natively');}};
    };
    const forms=[makeForm('/user/wishlist/1/property'),makeForm('/user/wishlist/1/property'),makeForm('/user/wishlist/1/rental',false)];
    const document={querySelectorAll:()=>forms,getElementById:id=>id==='wishlist-feedback'?feedback:id==='loginModal'?{}:null,addEventListener(name,handler){events[name]=handler;}};
    const window={FormData:class{constructor(form){this.saved=form.input.value;this.token='test-csrf';}},fetch:async(url,options)=>{
        requests.push({url,options});
        return fetchReply?fetchReply(url,options):{ok:true,json:async()=>({saved:options.body.saved==='1',message:options.body.saved==='1'?'Saved':'Removed'})};
    },bootstrap:{Modal:{getOrCreateInstance:()=>({show(){loginShown++;}})}},location:{reload(){throw new Error('Must not reload');}}};
    if(withToastr) window.toastr=Object.fromEntries(['success','error'].map(kind=>[kind,(message,_,options)=>alerts.push({kind,message,options})]));
    vm.runInNewContext(source,{window,document,AbortController,Set,setTimeout(fn,ms){const id=++nextTimer;timers.set(id,{fn,ms});return id;},clearTimeout(id){timers.delete(id);}});
    return {forms,feedback,requests,timers,alerts,loginShown:()=>loginShown,submit:async(index=0)=>{
        let prevented=false;await events.submit({target:forms[index],preventDefault(){prevented=true;}});return prevented;
    }};
}

test('saving and removing update every matching heart without navigation and retain the CSRF form body',async()=>{
    const p=page();assert.equal(await p.submit(),true);
    assert.equal(p.requests[0].options.method,'POST');
    assert.equal(p.requests[0].options.body.saved,'1');
    assert.equal(p.requests[0].options.body.token,'test-csrf');
    assert.equal(p.requests[0].options.credentials,'same-origin');
    assert.equal(p.requests[0].options.headers.Accept,'application/json');
    for(const form of p.forms.slice(0,2)) {
        assert.equal(form.button.attributes['aria-pressed'],'true');assert.equal(form.icon.attributes.fill,'currentColor');
        assert.equal(form.input.value,'0');assert.equal(form.button.attributes.title,'Remove');assert.equal(form.classes.has('is-saved'),true);
    }
    assert.equal(p.forms[2].input.value,'1');assert.equal(p.feedback.textContent,'Saved');
    await p.submit(1);
    assert.equal(p.requests[1].options.body.saved,'0');
    for(const form of p.forms.slice(0,2)) {
        assert.equal(form.button.attributes['aria-pressed'],'false');assert.equal(form.icon.attributes.fill,'none');
        assert.equal(form.input.value,'1');assert.equal(form.classes.has('is-saved'),false);assert.equal(form.button.disabled,false);
    }
    assert.equal(p.feedback.textContent,'Removed');assert.equal(p.feedback.hidden,false);
});

test('rapid clicks across duplicate hearts send one request until the first finishes',async()=>{
    let complete;const p=page({fetchReply:()=>new Promise(resolve=>{complete=resolve;})});
    const first=p.submit();assert.equal(p.forms[0].button.disabled,true);assert.equal(p.forms[1].button.disabled,true);
    assert.equal(p.forms[0].button.attributes['aria-busy'],'true');assert.equal(p.forms[2].button.disabled,false);
    await p.submit(1);assert.equal(p.requests.length,1);
    complete({ok:true,json:async()=>({saved:true,message:'Saved'})});await first;
    assert.equal(p.forms[0].button.disabled,false);assert.equal(p.forms[1].button.attributes['aria-busy'],'false');
});

test('failed network or invalid responses keep the previous heart state and allow retry',async()=>{
    for(const reply of [()=>{throw new Error('Offline');},()=>({ok:false,status:500}),()=>({ok:true,json:async()=>({saved:'true'})})]) {
        const p=page({saved:true,fetchReply:reply});await p.submit();
        assert.equal(p.forms[0].button.attributes['aria-pressed'],'true');assert.equal(p.forms[0].input.value,'0');
        assert.equal(p.forms[0].button.disabled,false);assert.equal(p.feedback.dataset.kind,'error');assert.equal(p.feedback.textContent,'Try again');
        await p.submit();assert.equal(p.requests.length,2);
    }
});

test('session and listing errors give clear feedback without changing saved state',async()=>{
    for(const [status,message] of [[401,'Log in'],[419,'Session expired'],[404,'Unavailable']]) {
        const p=page({fetchReply:()=>({ok:false,status})});await p.submit();
        assert.equal(p.feedback.textContent,message);assert.equal(p.forms[0].input.value,'1');assert.equal(p.forms[0].button.disabled,false);
        assert.equal(p.loginShown(),status===401?1:0);
    }
});

test('timed-out requests release all matching heart controls and preserve the current state',async()=>{
    const p=page({fetchReply:(_,options)=>new Promise((_,reject)=>options.signal.addEventListener('abort',()=>reject(new Error('Aborted'))))});
    const pending=p.submit();[...p.timers.values()].find(timer=>timer.ms===15000).fn();await pending;
    assert.equal(p.forms[0].button.disabled,false);assert.equal(p.forms[0].input.value,'1');assert.equal(p.feedback.textContent,'Try again');
});

test('the original success popup appears for both adding and removing without a second notice',async()=>{
    const p=page({withToastr:true});await p.submit();await p.submit();
    assert.deepEqual(p.alerts.map(({kind,message})=>({kind,message})),[
        {kind:'success',message:'Saved'},{kind:'success',message:'Removed'},
    ]);
    assert.equal(p.alerts[0].options.escapeHtml,true);
    assert.equal(p.feedback.hidden,true);
    assert.equal(p.forms[0].input.value,'1');
});

test('the original error popup appears when the update fails',async()=>{
    const p=page({withToastr:true,fetchReply:()=>({ok:false,status:500})});await p.submit();
    assert.equal(p.alerts.length,1);assert.equal(p.alerts[0].kind,'error');assert.equal(p.alerts[0].message,'Try again');
    assert.equal(p.feedback.hidden,true);assert.equal(p.forms[0].button.attributes['aria-pressed'],'false');
});
