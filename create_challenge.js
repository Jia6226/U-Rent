// Popup helper
(function(window){
    function showPopup(type, title, msg){
        try{
            var overlay = document.getElementById('popup-overlay');
            var popup = document.getElementById('popup');
            var icon = document.getElementById('popup-icon');
            var svg = document.getElementById('popup-svg');
            var titleEl = document.getElementById('popup-title');
            var textEl = document.getElementById('popup-text');
            var ok = document.getElementById('popup-ok');
            if(!overlay || !popup) return;
            if(type === 'reject' || type === 'error'){
                icon.classList.add('error');
                svg.innerHTML = '<line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>';
                ok.classList.add('error');
            } else {
                icon.classList.remove('error');
                svg.innerHTML = '<path d="M20 6L9 17l-5-5"/>';
                ok.classList.remove('error');
            }
            if(titleEl) titleEl.textContent = title || '';
            if(textEl) textEl.textContent = msg || '';
            overlay.style.display = 'block';
            popup.style.display = 'flex';
            function close(){ overlay.style.display='none'; popup.style.display='none'; }
            ok.focus(); ok.onclick = close; overlay.onclick = close;
        }catch(e){
            console.error('showPopup error', e);
        }
    }
    window.showPopup = showPopup;
})(window);
