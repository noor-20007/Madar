<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container ">
        <pre class="mb-0">Crafted with ❤ by CORE HOUSE TEAM </pre>
        <p></p>
    </div>
</footer>

<script>
// When pressing Enter in any input, move to the next input field
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input, textarea, select');
    
    inputs.forEach(function(input, index) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                
                // Find the next focusable element
                let nextIndex = index + 1;
                while (nextIndex < inputs.length) {
                    const nextInput = inputs[nextIndex];
                    if (nextInput && !nextInput.disabled && !nextInput.readOnly && nextInput.offsetParent !== null) {
                        nextInput.focus();
                        break;
                    }
                    nextIndex++;
                }
            }
        });
    });
});
</script>