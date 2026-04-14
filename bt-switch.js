const types = document.querySelectorAll(".type");
const userTypeInput = document.getElementById("user_type");

types.forEach(type => {
  type.addEventListener("click", () => {
    types.forEach(t => t.classList.remove("active"));
    type.classList.add("active");
    userTypeInput.value = type.getAttribute("data-type");
  });
});