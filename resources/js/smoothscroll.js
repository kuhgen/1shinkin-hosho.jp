
class Smoothscroll {
  constructor(){
    this.initialize();
  }
  initialize(){
    let elements = document.querySelectorAll("[data-scroll='smooth']");
    elements.forEach((element)=>{
      element.addEventListener('click', (e)=>{
        
        const currentTarget = e.currentTarget;
        const targetId = currentTarget.hash;
        const targetElement = document.querySelector(targetId) || document.documentElement;

        this.scrollTo(targetElement)
        e.preventDefault();
      });
    })
  }
  scrollTo(element, buffer = 0 ){
    const targetElement = element || document.documentElement;
    const rectTop = targetElement.getBoundingClientRect().top;
    const offsetTop = window.pageYOffset;
    const top = rectTop + offsetTop - buffer;
    window.scrollTo({
      top,
      behavior: "smooth"
    });
  }
}
export default Smoothscroll