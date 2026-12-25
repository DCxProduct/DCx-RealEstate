const {test}=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const vm=require('node:vm');
const source=fs.readFileSync(path.join(__dirname,'../public/main/js/valuation-map-rentals.js'),'utf8');
const fixture={id:'property:1',kind:'property',title:'Phum Buon <test>',price_label:'$300.00 USD',address:'Phum Buon',latitude:11.5389085,longitude:104.9178028,url:'/property/test'};
const settle=()=>new Promise(resolve=>setImmediate(resolve));

function page({searchLookup}={}) {
    const elements={},popups=[],requests=[];let focused=false;let feed=[fixture];
    const labels=Object.fromEntries(['loading','limited','count','empty','error','hidden','property','other','asking_price','terms','view','cluster','search_loading','search_error','search_empty','search_changed','search_count','search_limited'].map(k=>[k,k+' :count']));
    for(const id of ['show-rentals','refresh-rentals','rentals-status','filter-form','search','rental-search-form','rental-search','rental-search-status','rental-search-results']) {
        elements['vm-'+id]={events:{},checked:true,value:'',dataset:{},addEventListener(name,fn){this.events[name]=fn;},setAttribute(){},removeAttribute(){},replaceChildren(){this.innerHTML='';}};
    }
    elements['vm-rental-labels']={textContent:JSON.stringify(labels)};
    const layer={addTo(){return this;},clearLayers(){},addLayer(){}};
    const map={events:{},on(name,fn){this.events[name]=fn;},getBounds:()=>({getSouth:()=>11,getNorth:()=>12,getWest:()=>104,getEast:()=>105}),getZoom:()=>17,project:point=>({x:point[1]*1000,y:point[0]*1000}),hasLayer:()=>false,setView(point,zoom){this.point=[...point];this.zoom=zoom;},closePopup(){}};
    const L={layerGroup:()=>layer,divIcon:()=>({}),latLngBounds:()=>({getSouthWest:()=>({equals:()=>true}),getNorthEast:()=>({})}),marker:()=>({bindTooltip(){},on(){}}),popup:()=>({setLatLng(point){this.point=[...point];return this;},setContent(content){this.content=content;return this;},openOn(){popups.push(this);return this;}})};
    const context={window:{location:{href:'http://localhost/land-price-map'},addEventListener(){}},document:{hidden:false,getElementById:id=>elements[id],addEventListener(){}},L,URL,AbortController,setInterval:()=>1,clearInterval(){},setTimeout:()=>1,clearTimeout(){},fetch:async url=>{
        requests.push(String(url));return {ok:true,json:async()=>url.pathname.endsWith('/search')?(searchLookup?searchLookup(url):{listings:[fixture]}):{listings:feed}};
    }};
    vm.runInNewContext(source,context);
    context.window.DCxRentalMap.attach(map,{dataset:{rentalsUrl:'/rentals',rentalSearchUrl:'/rentals/search'}},{onFocus:()=>{focused=true;}});
    return {elements,map,popups,requests,focused:()=>focused,setFeed(value){feed=value;},async search(value){elements['vm-rental-search'].value=value;await elements['vm-rental-search-form'].events.submit({preventDefault(){}});},focus(){return elements['vm-rental-search-results'].events.click({target:{closest:()=>({dataset:{rentalResult:'0'}})}});}};
}

test('rental search safely displays title/address and focuses the exact approved pin',async()=>{
    const p=page();await settle();await p.search('Phum Buon');
    assert.match(p.requests.at(-1),/q=Phum\+Buon/);
    assert.match(p.elements['vm-rental-search-results'].innerHTML,/Phum Buon &lt;test&gt;/);
    assert.match(p.elements['vm-rental-search-results'].innerHTML,/300.00 USD/);
    await p.focus();
    assert.deepEqual(p.map.point,[fixture.latitude,fixture.longitude]);assert.equal(p.map.zoom,17);
    assert.deepEqual(p.popups[0].point,p.map.point);
    assert.match(p.popups[0].content,/Phum Buon &lt;test&gt;/);
    assert.equal(p.focused(),true);
    p.elements['vm-rental-search-form'].events.reset();
    assert.equal(p.elements['vm-rental-search-results'].innerHTML,'');
});
test('a rental withdrawn after search cannot be reopened from a stale result',async()=>{
    const p=page();await settle();await p.search('Phum Buon');p.setFeed([]);await p.focus();
    assert.equal(p.popups.length,0);assert.match(p.elements['vm-rental-search-status'].textContent,/search_changed/);
});
test('late search responses cannot replace a more recent query',async()=>{
    const pending=[];const p=page({searchLookup:()=>new Promise(resolve=>pending.push(resolve))});await settle();
    const first=p.search('old');await settle();const second=p.search('new');await settle();
    pending[1]({listings:[{...fixture,title:'New result'}]});await second;
    pending[0]({listings:[{...fixture,title:'Old result'}]});await first;
    assert.match(p.elements['vm-rental-search-results'].innerHTML,/New result/);
    assert.doesNotMatch(p.elements['vm-rental-search-results'].innerHTML,/Old result/);
});

test('rental search leaves valuation search and filters independent',async()=>{
    const p=page();await settle();
    p.elements['vm-search'].value='Phnom Penh';
    assert.equal(p.elements['vm-filter-form'].events.submit,undefined);
    assert.equal(p.elements['vm-filter-form'].events.reset,undefined);
    await p.search('Phum Buon');
    assert.equal(p.elements['vm-search'].value,'Phnom Penh');
    p.elements['vm-rental-search-form'].events.reset();
    assert.equal(p.elements['vm-search'].value,'Phnom Penh');
});
