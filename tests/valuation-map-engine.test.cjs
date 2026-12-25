const test = require('node:test');
const assert = require('node:assert/strict');
const engine = require('../public/main/js/valuation-map-engine.js');

const types = ['Residential Property', 'Vacant Land'];
const rows = [
    [11.55, 104.92, 100, 2024, 0, 'CASE-1', 'Phnom Penh, Cambodia', 100000, 1000],
    [11.5501, 104.9201, 200, 2025, 1, 'CASE-2', 'Phnom Penh, Cambodia', 200000, 1000],
    [11.5502, 104.9202, 300, 0, 0, 'CASE-3', 'Phnom Penh, Cambodia', 300000, 1000],
    [13.36, 103.85, 50, 2025, 1, 'CASE-4', 'Siem Reap, Cambodia', 50000, 1000],
];

test('median handles even, odd and empty samples without mutating the input', () => {
    const input = [300, 100, 200, 400];
    assert.equal(engine.median(input), 250);
    assert.deepEqual(input, [300, 100, 200, 400]);
    assert.equal(engine.median([300, 100, 200]), 200);
    assert.equal(engine.median([]), null);
});

test('year, first property type, rate and address filters combine correctly', () => {
    assert.deepEqual(engine.filterRows(rows, types, {year: '2024', type: '0', min: 90, max: 150, search: 'PHNOM Cambodia'}), [rows[0]]);
    assert.deepEqual(engine.filterRows(rows, types, {search: 'CASE-2'}), [rows[1]]);
    assert.deepEqual(engine.filterRows(rows, types, {year: '0'}), [rows[2]]);
});

test('a maximum of zero is not interpreted as an unlimited price', () => {
    assert.deepEqual(engine.filterRows(rows, types, {max: 0}), []);
    assert.deepEqual(engine.filterRows(rows, types, {min: 500, max: 100}), []);
});

test('filter choices count actual data and narrow against the other active filters', () => {
    const snapshot=JSON.stringify(rows);
    const all=engine.filterOptions(rows,types,{});
    assert.deepEqual(all.years,[{value:'2025',count:2},{value:'2024',count:1},{value:'0',count:1}]);
    assert.deepEqual(all.types,[{value:'0',label:'Residential Property',count:2},{value:'1',label:'Vacant Land',count:2}]);
    assert.equal(all.minimum,50);assert.equal(all.maximum,300);assert.equal(all.rateCount,4);
    const vacant=engine.filterOptions(rows,types,{type:'1'});
    assert.deepEqual(vacant.years,[{value:'2025',count:2}]);
    const year=engine.filterOptions(rows,types,{year:'2024'});
    assert.deepEqual(year.types,[{value:'0',label:'Residential Property',count:1}]);
    const location=engine.filterOptions(rows,types,{search:'Siem Reap',min:10,max:100});
    assert.deepEqual(location.years,[{value:'2025',count:1}]);
    assert.deepEqual(location.types,[{value:'1',label:'Vacant Land',count:1}]);
    assert.equal(JSON.stringify(rows),snapshot);
});

test('unknown years and unused property types are absent unless matching published rows exist', () => {
    const known=rows.filter(row=>row[3]!==0);
    const options=engine.filterOptions(known,[...types,'Unused category'],{});
    assert.ok(!options.years.some(choice=>choice.value==='0'));
    assert.ok(!options.types.some(choice=>choice.label==='Unused category'));
    const added=[...known,[11.55,104.92,400,2027,2,'NEW','Phnom Penh',null,null]];
    const updated=engine.filterOptions(added,[...types,'New user valuation type'],{});
    assert.deepEqual(updated.years[0],{value:'2027',count:1});
    assert.ok(updated.types.some(choice=>choice.label==='New user valuation type'&&choice.count===1));
    assert.deepEqual(engine.filterOptions([],types,{}),{years:[],types:[],yearTotal:0,typeTotal:0,minimum:null,maximum:null,rateCount:0});
});

test('zero rate constraints and zero-match selections are retained without fabricating options', () => {
    const options=engine.filterOptions(rows,types,{year:'2024',type:'1',max:0});
    assert.deepEqual(options.years,[]);assert.deepEqual(options.types,[]);
    assert.equal(options.yearTotal,0);assert.equal(options.typeTotal,0);assert.equal(options.minimum,null);
    const range=engine.filterOptions(rows,types,{year:'2025',type:'1',min:100,max:250});
    assert.deepEqual(range.years,[{value:'2025',count:1}]);
    assert.equal(range.minimum,50);assert.equal(range.maximum,200);
});

test('estimates use nearby records and exclude distant cities and unknown years from history', () => {
    const result = engine.estimate(rows, 11.55, 104.92);
    assert.equal(result.count, 3);
    assert.equal(result.coverage, 'Limited');
    assert.equal(result.suggestedRate, 200);
    assert.deepEqual(result.history.map(item => item.year), [2024, 2025]);
    assert.equal(result.comparables[0].row, rows[0]);
    assert.ok(result.comparables.every(item => item.distanceKm <= 10));
});

test('coverage and estimation radius respond to available evidence', () => {
    const nearby = Array.from({length: 12}, (_, index) => [11.55 + index / 100000, 104.92, 100 + index, 2025, 0, '', '', null, null]);
    const result = engine.estimate(nearby, 11.55, 104.92);
    assert.equal(result.radiusKm, 0.5);
    assert.equal(result.coverage, 'Strong');
    assert.equal(result.count, 12);
    assert.equal(result.comparables.length, 10);
});

test('empty filtered sets and out-of-range locations do not invent estimates', () => {
    assert.equal(engine.estimate([], 11.55, 104.92), null);
    assert.equal(engine.estimate(rows, 0, 0), null);
    assert.equal(engine.estimate(rows, NaN, 104.92), null);
    assert.equal(engine.estimate(rows, 91, 104.92), null);
    assert.equal(engine.distanceKm(11.55, 104.92, 11.55, 104.92), 0);
});
