// Simple form validation example
function validateForm(formId){
    let form = document.getElementById(formId);
    let valid = true;
    form.querySelectorAll("input[required], select[required]").forEach(function(input){
        if(!input.value){
            alert("Please fill "+input.name);
            valid = false;
            input.focus();
            return false;
        }
    });
    return valid;
}
