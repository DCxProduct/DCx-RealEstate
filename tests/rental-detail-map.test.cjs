const {test}=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const vm=require('node:vm');
const path=require('node:path');
const source=fs.readFileSync(path.join(__dirname,'../public/main/js/rental-detail-map.js'),'utf8');

function detail({latitude='11.5389085',longitude='104.9178028',available=true}={}) {
    const message={hidden:true},maps=[],markers=[];
    const element={dataset:{mapLat:latitude,mapLng:longitude,mapTitle:'Phum Buon "Map" <test>',mapAddress:'Phum Buon, Phnom Penh',mapZoom:'17'},nextElementSibling:message};
    const node=()=>({children:[],append(child){this.children.push(child);}});
    const leaflet={
        map(target,options){const map={options,setView(point,zoom){this.point=[...point];this.zoom=zoom;return this;}};maps.push(map);return map;},
        tileLayer:()=>({addTo(){}}),icon:options=>options,
        marker(point,options){const marker={point:[...point],options,addTo(){return this;},bindPopup(popup){this.popup=popup;}};markers.push(marker);return marker;},
    };
    const config={pinIcon:'/main/images/rental-location-pin.svg',labels:{location:'Rental location',missing:'Location missing',unavailable:'Map unavailable'}};
    const window={L:available?leaflet:undefined};
    vm.runInNewContext(source,{window,L:window.L,document:{readyState:'complete',getElementById:()=>({textContent:JSON.stringify(config)}),querySelectorAll:()=>[element],createElement:node}});
    return {message,maps,markers,window};
}

test('the detail map renders the exact saved position with a local, non-draggable pin and safe popup text',()=>{
    const page=detail();
    assert.deepEqual(page.maps[0].point,[11.5389085,104.9178028]);
    assert.deepEqual(page.markers[0].point,page.maps[0].point);
    assert.equal(page.maps[0].zoom,17);
    assert.equal(page.maps[0].options.scrollWheelZoom,false);
    assert.equal(page.markers[0].options.draggable,false);
    assert.equal(page.markers[0].options.icon.iconUrl,'/main/images/rental-location-pin.svg');
    assert.equal(page.markers[0].popup.children[0].textContent,'Phum Buon "Map" <test>');
    assert.equal(page.markers[0].popup.children[1].textContent,'Phum Buon, Phnom Penh');
    assert.equal(page.message.hidden,true);
    page.window.gMapHome();
    assert.equal(page.maps.length,1);
});
test('missing or invalid saved coordinates show a message instead of an invented location',()=>{
    for(const [latitude,longitude] of [['',''],['0','0'],['91','104.9'],['11','181'],['invalid','104.9']]) {
        const page=detail({latitude,longitude});
        assert.equal(page.maps.length,0);
        assert.equal(page.message.hidden,false);
        assert.equal(page.message.textContent,'Location missing');
    }
});
test('an unavailable map library shows a useful message',()=>{
    const page=detail({available:false});
    assert.equal(page.maps.length,0);
    assert.equal(page.message.hidden,false);
    assert.equal(page.message.textContent,'Map unavailable');
});
