let btn = document.querySelector('.component-scrollup-button');
let threshold = window.innerHeight*0.5;
let lastKnownScrollPosition = 0;
let ticking = false;
let isShown = false;

function toggle(scrollPos) {

    if( scrollPos > threshold){
      if( !isShown){
        btn.classList.add('in');
        isShown = true;
      }
    }else{
      if(isShown){
        btn.classList.remove('in');
        isShown = false;
      }
    }
    
}

document.addEventListener('scroll', (e) => {
  lastKnownScrollPosition = window.scrollY;

  if (!ticking) {
    window.requestAnimationFrame(() => {
      toggle(lastKnownScrollPosition);
      ticking = false;
    });

    ticking = true;
  }
});