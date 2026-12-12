const test = require('node:test');
const assert = require('node:assert/strict');
// Execute the actual classic browser script in a CommonJS-like test wrapper.
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const code = fs.readFileSync(path.join(__dirname,'../../public/js/ltw04-size-guide.js'),'utf8');
const testModule = {exports:{}};
vm.runInThisContext('(function(module){\n' + code + '\n})')(testModule);
const {recommendLetters,recommendWaist,availability} = testModule.exports;
const rows = [
    {id:1,kich_thuoc:'M',mau_sac:'Đen',ton_kho:6},
    {id:2,kich_thuoc:'L',mau_sac:'Đen',ton_kho:0},
    {id:3,kich_thuoc:'L',mau_sac:'Trắng',ton_kho:3},
    {id:4,kich_thuoc:'2XL',mau_sac:'Trắng',ton_kho:2},
];
test('male 170 cm 60 kg -> M',()=>assert.deepEqual(recommendLetters('nam',170,60),{size:'M'}));
test('height and weight both considered',()=>assert.deepEqual(recommendLetters('nam',170,70),{size:'L'}));
test('female 160 cm 52 kg -> M',()=>assert.deepEqual(recommendLetters('nu',160,52),{size:'M'}));
test('inclusive exact boundaries',()=>assert.deepEqual(recommendLetters('nam',172,65),{size:'M'}));
test('invalid or missing measurement',()=>assert.deepEqual(recommendLetters('nam',NaN,60),{error:'invalid'}));
test('outside reference chart',()=>assert.deepEqual(recommendLetters('nam',195,110),{error:'outside'}));
test('numeric jeans waist',()=>assert.deepEqual(recommendWaist(76),{size:'30'}));
test('invalid waist',()=>assert.deepEqual(recommendWaist(0),{error:'invalid'}));
test('exact size and selected color in stock',()=>assert.equal(availability(rows,'M','Đen').inStock,true));
test('out of stock; same size in another color',()=>assert.deepEqual(availability(rows,'L','Đen'),{current:rows[1],inStock:false,otherColors:['Trắng']}));
test('no size match; never silently substitute',()=>assert.deepEqual(availability(rows,'S','Đen'),{current:null,inStock:false,otherColors:[]}));
test('XXL alias',()=>assert.equal(availability(rows,'XXL','Trắng').inStock,true));
