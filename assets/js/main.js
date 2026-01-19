// LOGIN / REGISTER TOGGLE
const loginTab = document.getElementById('loginTab');
const registerTab = document.getElementById('registerTab');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');

if(loginTab && registerTab){
    loginTab.addEventListener('click',()=>{
        loginForm.classList.remove('hidden');
        registerForm.classList.add('hidden');
    });
    registerTab.addEventListener('click',()=>{
        loginForm.classList.add('hidden');
        registerForm.classList.remove('hidden');
    });
}

// FAQ TOGGLE
document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => {
        const a = q.nextElementSibling;
        if(a){
            a.classList.toggle('hidden'); // Tailwind way
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {

    // SUCCESS COUNTER
    let count = 0;
    const counter = document.getElementById('counter');

    if(counter){
        const target = 120; // change as needed
        const interval = setInterval(() => {
            if(count < target){
                count++;
                counter.innerText = count;
            } else {
                clearInterval(interval);
            }
        }, 30);
    }

});
// INCIDENT FORM SUBMIT
const incidentForm = document.getElementById('incidentForm');
if(incidentForm){
    incidentForm.addEventListener('submit', async function(e){
        e.preventDefault();
        const formData = new FormData(incidentForm);
        const r = await fetch('backend/submit.php',{ method:'POST', body: formData });
        const data = await r.json();
        const result = document.getElementById('result');
        const pdfBtn = document.getElementById('pdfBtn');
        if(data.status==='success'){
            result.innerHTML = 'Incident Matched Successfully';
            pdfBtn.href = 'backend/generate_pdf.php?id='+data.id;
            pdfBtn.classList.remove('hidden');
        } else {
            result.innerHTML = 'Error! Try Again';
        }
    });
}
