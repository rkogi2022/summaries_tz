//Contains utility functions to be used system-wide 
function to_url(url){
    //console.log(url);
    window.location.href = url; 
}

function highlightElement(element) {
    const className = element.className;
    const elementsWithClassName = document.getElementsByClassName(className);
  
    // Remove styles from all elements with the same class
    for (let i = 0; i < elementsWithClassName.length; i++) {
      elementsWithClassName[i].style.backgroundColor = '';
      elementsWithClassName[i].style.color = '';
      elementsWithClassName[i].style.fontWeight = '';
    }
  
    // Apply styles to the clicked element
    element.style.backgroundColor = 'yellow';
    element.style.color = 'black';
    element.style.fontWeight = 'bold';
  }