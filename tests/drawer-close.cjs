const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict'),path=require('node:path');
const root=process.argv[2]||process.cwd(),observe=process.argv.includes('--observe');
const src=fs.readFileSync(path.join(root,'public/assets/admin.js'),'utf8');
const start=src.indexOf("document.addEventListener('click',async e=>"),end=src.indexOf('async function savePolicy()',start);
assert(start>=0&&end>start);const rootElement={innerHTML:'open'},handlers={},errors=[];
const document={addEventListener:(event,handler)=>handlers[event]=handler,querySelector:selector=>{assert.equal(selector,'#drawer-root');return rootElement;}};
const context={document,toast:message=>errors.push(message)};vm.runInNewContext(src.slice(start,end),context);
const keyStart=src.indexOf("document.addEventListener('keydown'");vm.runInNewContext(src.slice(keyStart,src.indexOf('render();})();',keyStart)),context);
(async()=>{
 const click=async target=>{rootElement.innerHTML='open';await handlers.click({target});return rootElement.innerHTML==='';};
 const overlay=await click({matches:selector=>selector==='.drawer-overlay',closest:()=>null});
 const pane=await click({matches:()=>false,closest:()=>null});
 const notes=await click({matches:()=>false,closest:()=>null,tagName:'TEXTAREA'});
 const close=await click({matches:()=>false,closest:()=>({dataset:{action:'close-drawer'}})});
 rootElement.innerHTML='open';handlers.keydown({key:'Escape'});const escape=rootElement.innerHTML==='';
 rootElement.innerHTML='open';handlers.keydown({key:'Enter'});const enter=rootElement.innerHTML==='';
 const result={overlay_closes:overlay,pane_closes:pane,notes_closes:notes,x_closes:close,escape_closes:escape,enter_closes:enter,errors};console.log(JSON.stringify(result));
 if(!observe){assert.deepEqual(result,{overlay_closes:true,pane_closes:false,notes_closes:false,x_closes:true,escape_closes:true,enter_closes:false,errors:[]});console.log('PASS drawer: backdrop closes; pane and notes stay open; X and Escape preserved; no action/save requests');}
})().catch(e=>{console.error(e);process.exitCode=1;});
