const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const engine = require('../public/main/js/rental-location-engine.js');
const boundaries = JSON.parse(fs.readFileSync(require('node:path').join(__dirname, '../public/main/data/cambodia-provinces.geojson')));

test('Cambodia validation includes domestic cities and rejects foreign coordinates and empty fields', () => {
    for (const point of [[11.5564,104.9282],[13.3633,103.8564],[10.6104,104.1815]]) assert.ok(engine.contains(boundaries, ...point));
    for (const point of [[13.75,100.5],[10.8,106.6],[0,0],['',104.9],[null,104.9],[Infinity,104.9],[91,104.9]]) assert.equal(engine.contains(boundaries, ...point),false);
});
test('province bounds support all 25 existing codes and preserve leading-zero lookup compatibility', () => {
    for (let code=1;code<=25;code++) assert.ok(engine.provinceBounds(boundaries,String(code).padStart(2,'0')));
    assert.deepEqual(engine.provinceBounds(boundaries,'01'),engine.provinceBounds(boundaries,'1'));
    assert.equal(engine.provinceBounds(boundaries,'unknown'),null);
});
test('polygon holes and disjoint multipolygons are respected', () => {
    const data={features:[{geometry:{type:'MultiPolygon',coordinates:[[[[0,0],[4,0],[4,4],[0,4],[0,0]],[[1,1],[3,1],[3,3],[1,3],[1,1]]],[[[6,6],[8,6],[8,8],[6,8],[6,6]]]]}}]};
    assert.ok(engine.contains(data,.5,.5));assert.equal(engine.contains(data,2,2),false);assert.ok(engine.contains(data,7,7));
});

function picker({googleStatus, existing, keyAvailable=Boolean(googleStatus), areaLookup}={}) {
    const timers=new Map(), maps=[], markers=[], elements={}, formEvents={}; let nextId=0, status;
    const select=value=>({value,options:[{text:'Selected place'}],selectedIndex:0,addEventListener(type,fn){this[type]=fn;}});
    for(const id of ['province','district','commune','village']) elements[id]=select({province:'12',district:'1201',commune:'120101',village:''}[id]);
    for(const id of ['latitude','longitude','home','street','address']) elements[id]={value:id==='address'?'Original address':existing && id==='latitude'?String(existing[0]):existing && id==='longitude'?String(existing[1]):''};
    const form={addEventListener(name,fn){formEvents[name]=fn;}};
    elements.map={style:{},classList:{add(){}},closest:()=>form,before(node){status=node;},setAttribute(){},replaceChildren(){},scrollIntoView(){}};
    const labels=Object.fromEntries(['loading','ready','fallback','selected','required','invalid','unavailable','boundary_unavailable','no_result','pin','locating','area_reference','parent_reference'].map(key=>[key,key==='selected'?'Selected :coordinates':key.includes('reference')?key+' :area':key]));
    elements['rental-location-config']={textContent:JSON.stringify({key:keyAvailable?'AIza'+'a'.repeat(35):'',boundaries:'/boundary',areaUrl:'/area',pinIcon:'/rental-pin.svg',images:'/images',labels})};
    const map=type=>{const m={type,events:{},on(name,fn){this.events[name]=fn;return this;},addListener(name,fn){this.events[name]=fn;},setView(point,zoom){this.view={point:[...point],zoom};return this;},stop(){},fitBounds(bounds){this.bounds=bounds;},setCenter(){},setZoom(){},removeLayer(){},invalidateSize(){}};maps.push(m);return m;};
    const marker=(point,options)=>{const m={point:point&&[...point],options,events:{},addTo(){return this;},on(name,fn){this.events[name]=fn;return this;},addListener(){},setLatLng(point){this.point=[...point];},getLatLng(){return {lat:this.point[0],lng:this.point[1]};},setPosition(){},setMap(){}};markers.push(m);return m;};
    const google=googleStatus?{maps:{Geocoder:class{geocode(query,callback){callback(googleStatus==='OK'?[{address_components:[{types:['country'],short_name:'KH'}],geometry:{location:{lat:()=>11.5564,lng:()=>104.9282}},formatted_address:'Resolved Cambodian address'}]:[],googleStatus);}},Map:class{constructor(){return map('google');}},Marker:class{constructor(){return marker();}}}}:undefined;
    const window={DCxRentalLocationEngine:engine,google,location:{href:'http://localhost/form'}};
    const context={window,google,L:{icon:options=>options,map:()=>map('fallback'),tileLayer:()=>({addTo(){}}),marker},document:{getElementById:id=>elements[id],createElement:()=>({dataset:{},setAttribute(){}}),head:{append(){}}},fetch:async(url,options)=>({ok:true,json:async()=>String(url)==='/boundary'?boundaries:areaLookup?areaLookup(new URL(url),options):{location:null}}),setTimeout:(fn,delay)=>{const id=++nextId;timers.set(id,{fn,delay});return id;},clearTimeout:id=>timers.delete(id),queueMicrotask,URL,AbortController,URLSearchParams,console};
    window.L = context.L;
    vm.runInNewContext(fs.readFileSync(require('node:path').join(__dirname,'../public/main/js/rental-location.js'),'utf8'),context);
    return {elements,window,maps,markers,formEvents,status:()=>status,change(id,value){elements[id].value=value;elements[id].change();},advance(delay){for(const [id,timer] of [...timers])if(timer.delay===delay){timers.delete(id);timer.fn();}}};
}
const settle=()=>new Promise(resolve=>setImmediate(resolve));
test('a denied Google lookup switches to a selectable map without changing address or inventing a location',async()=>{
    const page=picker({googleStatus:'REQUEST_DENIED'});
    page.window.geocodeIfCambodia('A Cambodian rental');page.advance(250);await settle();
    assert.equal(page.maps.at(-1).type,'fallback');
    assert.equal(page.elements.latitude.value,'');assert.equal(page.elements.longitude.value,'');
    assert.equal(page.elements.address.value,'Original address');
    await page.maps.at(-1).events.click({latlng:{lat:11.5564,lng:104.9282}});
    assert.equal(Number(page.elements.latitude.value),11.5564);assert.equal(Number(page.elements.longitude.value),104.9282);
    assert.equal(page.status().dataset.state,'selected');
});
test('a missing key uses the backup picker, blocks Next until selection and rejects non-Cambodian pins',async()=>{
    const page=picker();await settle();
    let prevented=false;
    page.formEvents.click({target:{closest:()=>({closest:()=>({contains:()=>true})})},preventDefault(){prevented=true;},stopImmediatePropagation(){}});
    assert.ok(prevented);assert.equal(page.status().textContent,'required');
    await page.window.setRentalLocation(13.75,100.5);assert.equal(page.elements.latitude.value,'');
    await page.window.setRentalLocation(11.5564,104.9282);
    await page.window.setRentalLocation(10.8,106.6);assert.equal(Number(page.elements.latitude.value),11.5564);
});
test('editing preserves saved coordinates until a new area is chosen',async()=>{
    const page=picker({existing:[11.5564,104.9282]});await settle();
    assert.equal(page.elements.latitude.value,'11.5564');
    page.elements.province.value='17';page.elements.province.change();await settle();
    assert.equal(page.elements.latitude.value,'');assert.equal(page.elements.longitude.value,'');
});

test('authorized Google geocoding keeps its original address and coordinate behavior',async()=>{
    const page=picker({googleStatus:'OK'});
    page.window.geocodeIfCambodia('A Cambodian address');page.advance(250);await settle();
    assert.equal(page.maps.length,1);assert.equal(page.maps[0].type,'google');
    assert.equal(Number(page.elements.latitude.value),11.5564);assert.equal(page.elements.address.value,'Resolved Cambodian address');
    await page.window.gm_authFailure();await settle();
    assert.equal(page.maps.at(-1).type,'fallback');assert.equal(Number(page.elements.latitude.value),11.5564);
    assert.equal(page.elements.address.value,'Resolved Cambodian address');
});
test('a Google SDK timeout still opens a usable map without saving default coordinates',async()=>{
    const page=picker({keyAvailable:true});page.advance(10000);await settle();
    assert.equal(page.maps.at(-1).type,'fallback');assert.equal(page.elements.latitude.value,'');
});

const reference = (type,latitude,longitude,label=type,precision='selected_area') => ({location:{type,latitude,longitude,label,precision,zoom:{province:9,district:12,commune:15,village:17}[type]}});
test('each area selection moves a visible reference pin, then dragging confirms the actual rental position',async()=>{
    const points={province:[11.5761,104.9170],district:[11.5504,104.9314],commune:[11.5412,104.9144],village:[11.5386,104.9171]};
    const page=picker({areaLookup:url=>{
        const type=['village','commune','district','province'].find(type=>url.searchParams.get(type));
        return reference(type,...points[type]);
    }});
    await settle();
    for(const [type,code] of [['province','12'],['district','1201'],['commune','120110'],['village','12011004']]){
        for(const child of ['district','commune','village'].slice(['province','district','commune','village'].indexOf(type))) page.elements[child].value='';
        page.change(type,code);await settle();
        assert.deepEqual(page.markers.at(-1).point,points[type]);
        assert.equal(page.markers.at(-1).options.icon.iconUrl,'/rental-pin.svg');
        if(type!=='province') assert.equal(page.maps.at(-1).view.zoom,{district:12,commune:15,village:17}[type]);
        assert.equal(page.elements.latitude.value,'');assert.equal(page.elements.longitude.value,'');
        assert.equal(page.status().dataset.state,'reference');
    }
    const pin=page.markers.at(-1);pin.point=[11.5387,104.9173];
    pin.events.dragend();await settle();
    assert.equal(Number(page.elements.latitude.value),11.5387);assert.equal(Number(page.elements.longitude.value),104.9173);
    assert.equal(page.status().dataset.state,'selected');
    page.change('village','12011001');await settle();
    assert.equal(page.elements.latitude.value,'');
});
test('a missing village reference is clearly identified as a parent area',async()=>{
    const page=picker({areaLookup:()=>reference('commune',11.5412,104.9144,'Tuol Tumpung Ti Muoy','parent_area')});await settle();
    assert.equal(page.status().textContent,'parent_reference Tuol Tumpung Ti Muoy');
    assert.equal(page.elements.latitude.value,'');
});
test('late area responses cannot replace a newer village or a manually selected pin',async()=>{
    const pending=[];
    const page=picker({areaLookup:url=>new Promise(resolve=>pending.push({url,resolve}))});await settle();
    page.change('village','12011004');await settle();
    pending[1].resolve(reference('village',11.5386,104.9171));await settle();
    pending[0].resolve(reference('commune',11.5412,104.9144));await settle();
    assert.deepEqual(page.markers.at(-1).point,[11.5386,104.9171]);
    page.change('village','12011001');await settle();
    await page.window.setRentalLocation(11.5363,104.9166);
    pending[2].resolve(reference('village',11.5361,104.9163));await settle();
    assert.deepEqual(page.markers.at(-1).point,[11.5363,104.9166]);
    assert.equal(Number(page.elements.latitude.value),11.5363);
    assert.equal(page.status().dataset.state,'selected');
});
