// document.querySelectorAll('.accordion-toggle').forEach(toggle => {
//     toggle.addEventListener('click', () => {
//       toggle.classList.toggle('-');
//       toggle.classList.toggle('+');
//       toggle.parentElement.nextElementSibling.classList.toggle('show');
//     });
//   });
  
// document.addEventListener("DOMContentLoaded", function() {
//   const toggles = document.querySelectorAll(".accordion-toggle");

//   toggles.forEach(function(toggle) {
//     toggle.addEventListener("click", function() {
//       const content = this.parentElement.nextElementSibling;

//       if (content.style.display === "none") {
//         content.style.display = "block";
//         this.textContent = "-";
//       } else {
//         content.style.display = "none";
//         this.textContent = "+";
//       }
//     });
//   });
// });

document.addEventListener("DOMContentLoaded", function() {
  const toggles = document.querySelectorAll(".accordion-toggle");

  toggles.forEach(function(toggle) {
    toggle.addEventListener("click", function() {
      const content = this.parentElement.nextElementSibling;

      if (content.style.display === "none" || content.style.display === "") {
        content.style.display = "block";
        this.textContent = "-";
      } else {
        content.style.display = "none";
        this.textContent = "+";
      }
    });
  });
});

