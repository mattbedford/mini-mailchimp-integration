document.addEventListener( 'DOMContentLoaded', function() {
    const forms = document.querySelectorAll( '.mini-mc-form' );
    
    forms.forEach( function( form ) {
        form.addEventListener( 'submit', async function( e ) {
            e.preventDefault();
            
            const submitBtn = form.querySelector( 'button[type="submit"]' );
            const messageDiv = form.querySelector( '.form-message' );
            const originalBtnText = submitBtn.textContent;
            
            // Disable button and show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Subscribing...';
            messageDiv.style.display = 'none';
            
            // Get form data
            const formData = new FormData( form );
            const data = {
                email: formData.get( 'email' ),
                fname: formData.get( 'fname' ),
                lname: formData.get( 'lname' ),
                gdpr_consent: formData.get( 'gdpr_consent' ) ? true : false
            };
            
            try {
                const response = await fetch( '/wp-json/mini-mc/v1/subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': wpApiSettings.nonce
                    },
                    body: JSON.stringify( data )
                } );
                
                const result = await response.json();
                
                if ( response.ok && result.success ) {
                    messageDiv.textContent = result.message;
                    messageDiv.className = 'form-message success';
                    messageDiv.style.display = 'block';
                    form.reset();
                } else {
                    const errorMsg = result.message || 'Something went wrong. Please try again.';
                    messageDiv.textContent = errorMsg;
                    messageDiv.className = 'form-message error';
                    messageDiv.style.display = 'block';
                }
                
            } catch ( error ) {
                messageDiv.textContent = 'Network error. Please try again.';
                messageDiv.className = 'form-message error';
                messageDiv.style.display = 'block';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            }
        } );
    } );
} );