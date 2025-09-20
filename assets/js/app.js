

(function () {
  'use strict'
  var forms = document.querySelectorAll('#empleadoForm')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        var sexoChecked = form.querySelector('input[name="sexo"]:checked');
        if (!sexoChecked) {
          var feedback = document.getElementById('sexoFeedback');
          if (feedback) feedback.style.display = 'block';
        } else {
          var feedback = document.getElementById('sexoFeedback');
          if (feedback) feedback.style.display = 'none';
        }

        if (!form.checkValidity() || !sexoChecked) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
