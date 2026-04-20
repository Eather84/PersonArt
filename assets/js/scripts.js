(function(){
  function qs(sel, root=document){ return root.querySelector(sel); }
  function qsa(sel, root=document){ return Array.from(root.querySelectorAll(sel)); }

  async function post(url, data){
    const fd = new FormData();
    Object.entries(data).forEach(([k,v])=>fd.append(k,v));
    const res = await fetch(url, {method:'POST', body: fd});
    return res.json();
  }

  async function get(url){
    const res = await fetch(url);
    return res.json();
  }

  window.openLightbox = async function(src, isV, filename){
    const lb = document.getElementById('lightbox');
    const inner = document.getElementById('lightbox-inner');
    const metaBox = document.getElementById('lightbox-meta');

    inner.innerHTML = isV
      ? `<video src="${src}" controls autoplay style="width:100%"></video>`
      : `<img src="${src}" alt="">`;

    lb.style.display = 'flex';

    // Load meta/likes/fav
    if(metaBox && filename){
      metaBox.classList.add('loading');
      try{
        const data = await get(`api_meta.php?file=${encodeURIComponent(filename)}`);
        if(data && data.ok){
          const title = (data.meta && data.meta.title) ? data.meta.title : '';
          const comment = (data.meta && data.meta.comment) ? data.meta.comment : '';
          const likes = Number(data.likes||0);

          qs('#lb-title').textContent = title || 'Exposition';
          qs('#lb-comment').textContent = comment || '—';
          qs('#lb-like-count').textContent = likes;

          const liked = localStorage.getItem('pa_liked_'+filename) === '1';
          const likeBtn = qs('#lb-like');
          if(likeBtn){
            likeBtn.dataset.file = filename;
            likeBtn.disabled = liked;
            likeBtn.classList.toggle('is-disabled', liked);
          }

          const favBtn = qs('#lb-fav');
          if(favBtn){
            favBtn.dataset.file = filename;
            favBtn.classList.toggle('is-fav', !!data.favorite);
            favBtn.style.display = (window.PA_IS_ADMIN ? 'inline-flex' : 'none');
          }
        }
      }catch(e){}
      metaBox.classList.remove('loading');
    }
  }

  window.closeLightbox = function(){
    document.getElementById('lightbox').style.display = 'none';
    document.getElementById('lightbox-inner').innerHTML = '';
  }

  function bindLikeButtons(){
    const buttons = qsa('.btn-like, #lb-like');
    buttons.forEach(btn=>{
      if(btn.dataset.bound) return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', async (e)=>{
        e.preventDefault(); e.stopPropagation();
        const file = btn.dataset.file;
        if(!file) return;

        const key = 'pa_liked_'+file;
        if(localStorage.getItem(key)==='1'){
          btn.classList.add('is-disabled');
          btn.disabled = true;
          return;
        }

        btn.disabled = true;
        try{
          const data = await post('api_like.php', {file});
          if(data && (data.ok || data.ok===false)){
            // update counts everywhere
            qsa(`[id="like-count-${CSS.escape(file)}"]`).forEach(el=>el.textContent = data.count);
            const lbCount = qs('#lb-like-count');
            if(lbCount) lbCount.textContent = data.count;

            if(data.ok){
              localStorage.setItem(key,'1');
              btn.classList.add('is-disabled');
            } else {
              // already liked according to server
              localStorage.setItem(key,'1');
              btn.classList.add('is-disabled');
            }
          }
        }catch(err){
          btn.disabled = false;
        }
      });
    });
  }

  function bindFavButtons(){
    const buttons = qsa('.btn-fav, #lb-fav');
    buttons.forEach(btn=>{
      if(btn.dataset.bound) return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', async (e)=>{
        e.preventDefault(); e.stopPropagation();
        if(!window.PA_IS_ADMIN) return;
        const file = btn.dataset.file;
        if(!file) return;
        try{
          const data = await post('api_favorite.php', {file});
          if(data && data.ok){
            // sync all fav buttons for that file
            qsa(`.btn-fav[data-file="${CSS.escape(file)}"], #lb-fav`).forEach(el=>{
              el.classList.toggle('is-fav', !!data.favorite);
            });
          }
        }catch(err){}
      });
    });
  }

  document.addEventListener('DOMContentLoaded', ()=>{
    bindLikeButtons();
    bindFavButtons();

    // Smooth scroll for subnav anchors
    qsa('a[data-scroll]').forEach(a=>{
      a.addEventListener('click', (e)=>{
        const target = a.getAttribute('href');
        if(target && target.startsWith('#')){
          const el = document.querySelector(target);
          if(el){
            e.preventDefault();
            el.scrollIntoView({behavior:'smooth', block:'start'});
          }
        }
      });
    });
  });

  // Expose rebinding for dynamic content (if needed)
  window.PA_bindUI = function(){ bindLikeButtons(); bindFavButtons(); }
})();

// Back to top button
(function(){
  const btn = document.getElementById('backToTop');
  if(!btn) return;
  const toggle = () => {
    if(window.scrollY > 180){
      btn.classList.add('is-visible');
    } else {
      btn.classList.remove('is-visible');
    }
  };
  window.addEventListener('scroll', toggle, {passive:true});
  toggle();
  btn.addEventListener('click', () => {
    window.scrollTo({top:0, behavior:'smooth'});
  });
})();
