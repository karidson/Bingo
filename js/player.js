const API='api';
const POLL_INTERVAL=1500;
let token=localStorage.getItem('bingo_token')||null;
let myItems=[];

document.getElementById('btn_join').addEventListener('click',async()=>{
  if(!token){
    const res=await fetch(API+'/create_card.php',{method:'POST'});
    const j=await res.json();
    token=j.token;
    localStorage.setItem('bingo_token',token);
    myItems=j.items;
    showCard(myItems);
  }
});

function showCard(items){
  document.getElementById('enter').style.display='none';
  document.getElementById('card_area').style.display='block';
  const grid=document.getElementById('card_grid');
  grid.innerHTML='';
  fetch('api/get_names_for_ids.php?ids='+encodeURIComponent(JSON.stringify(items)))
    .then(r=>r.json())
    .then(data=>{
      data.forEach(obj=>{
        const div=document.createElement('div');
        div.className='card-cell';
        div.dataset.id=obj.id;
        div.textContent=obj.nome;
        grid.appendChild(div);
      });
    });
}

setInterval(async()=>{
  if(!token)return;
  const res=await fetch(API+'/poll.php?token='+token);
  const j=await res.json();
  if(j.drawn&&j.drawn.length){
    document.getElementById('draws').innerHTML='Sorteados: '+j.drawn.map(x=>x.nome).join(', ');
    j.drawnIds.forEach(id=>{
      const el=document.querySelector('.card-cell[data-id="'+id+'"]');
      if(el)el.classList.add('marked');
    });
  }
},POLL_INTERVAL);

document.getElementById('btn_claim').addEventListener('click',async()=>{
  const res=await fetch(API+'/claim.php',{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({token})
  });
  const j=await res.json();
  document.getElementById('claim_status').textContent=j.message;
});