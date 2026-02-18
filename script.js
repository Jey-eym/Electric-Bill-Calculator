

document.addEventListener('DOMContentLoaded', function () {

    const form    = document.getElementById('billForm');
    if (!form) return; 

    const nameIn  = document.getElementById('consumer_name');
    const typeIn  = document.getElementById('customer_type');
    const prevIn  = document.getElementById('previous_reading');
    const currIn  = document.getElementById('current_reading');
    const warning = document.getElementById('liveWarning');
    const btn     = document.getElementById('submitBtn');

    function checkReadings() {
        const prev = parseFloat(prevIn.value);
        const curr = parseFloat(currIn.value);

        if (!isNaN(prev) && !isNaN(curr) && curr < prev) {
            warning.style.setProperty('display', 'flex', 'important');
            currIn.classList.add('error');
            btn.disabled = true;
        } else {
            warning.style.setProperty('display', 'none', 'important');
            currIn.classList.remove('error');
            btn.disabled = false;
        }
    }

    prevIn.addEventListener('input', checkReadings);
    currIn.addEventListener('input', checkReadings);

    
    form.addEventListener('submit', function (e) {
        clearErrors();
        let ok = true;

        if (!nameIn.value.trim()) {
            setError(nameIn, 'err_name', 'Consumer name is required.');
            ok = false;
        }

        if (!typeIn.value) {
            setError(typeIn, 'err_type', 'Please select a customer type.');
            ok = false;
        }

        if (prevIn.value === '') {
            setError(prevIn, 'err_prev', 'Enter the previous reading.');
            ok = false;
        }

        if (currIn.value === '') {
            setError(currIn, 'err_curr', 'Enter the current reading.');
            ok = false;
        }

        const prev = parseFloat(prevIn.value);
        const curr = parseFloat(currIn.value);
        if (!isNaN(prev) && !isNaN(curr) && curr < prev) {
            setError(currIn, 'err_curr', 'Current reading cannot be lower than previous.');
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
           
            const first = form.querySelector('.error');
            if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Calculating…';
            btn.disabled  = true;
        }
    });

    
    function setError(field, errId, msg) {
        field.classList.add('error');
        const el = document.getElementById(errId);
        if (el) el.textContent = msg;
    }

    function clearErrors() {
        form.querySelectorAll('.error').forEach(f => f.classList.remove('error'));
        ['err_name','err_type','err_prev','err_curr'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '';
        });
    }

});