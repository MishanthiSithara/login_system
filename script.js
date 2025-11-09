document.querySelectorAll("form").forEach(form => {
  form.addEventListener("submit", e => {
    const inputs = form.querySelectorAll("input[required]");
    let valid = true;
    inputs.forEach(input => {
      if (input.value.trim() === "") valid = false;
    });
    if (!valid) {
      alert("Please fill all fields!");
      e.preventDefault();
    }
  });
});

