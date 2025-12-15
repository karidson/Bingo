document.getElementById('btn_draw').addEventListener('click',async()=>{
  const key=document.getElementById('admin_key').value;
  const form=new FormData();
  form.append('key',key);
  const res=await fetch('api/draw.php',{method:'POST',body:form});
  const j=await res.json();
  if(j.ok){
    document.getElementById('last_draw').textContent='Sorteado: '+j.nome;
  }else{
    document.getElementById('last_draw').textContent='Erro: '+(j.error||JSON.stringify(j));
  }
});

async function loadClaims(){
  const res=await fetch('api/list_claims.php');
  const j=await res.json();
  const area=document.getElementById('claims');
  area.innerHTML='';
  j.forEach(c=>{
    const div=document.createElement('div');
    div.innerHTML=`Cartela #${c.card_id} - status ${c.status} <button onclick="validate(${c.id},1)">Validar</button> <button onclick="validate(${c.id},0)">Rejeitar</button>`;
    area.appendChild(div);
  });
}
loadClaims();

async function validate(id,ok){
  const res=await fetch('api/validate_claim.php',{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({id,ok,key:document.getElementById('admin_key').value})
  });
  const j=await res.json();
  alert(j.message);
  loadClaims();
}