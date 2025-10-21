<?php
// Generate unique IDs for this form instance
$form_id = 'mc-form-' . uniqid();
?>

<div class="mini-mc-form-wrapper">
    <form id="<?php echo esc_attr( $form_id ); ?>" class="mini-mc-form">
        
        <div class="form-field">
            <label for="<?php echo esc_attr( $form_id ); ?>-email">
                Email Address *
            </label>
            <input 
                type="email" 
                id="<?php echo esc_attr( $form_id ); ?>-email"
                name="email" 
                required 
            />
        </div>

        <div class="form-field">
            <label for="<?php echo esc_attr( $form_id ); ?>-fname">
                First Name
            </label>
            <input 
                type="text" 
                id="<?php echo esc_attr( $form_id ); ?>-fname"
                name="fname" 
            />
        </div>

        <div class="form-field">
            <label for="<?php echo esc_attr( $form_id ); ?>-lname">
                Last Name
            </label>
            <input 
                type="text" 
                id="<?php echo esc_attr( $form_id ); ?>-lname"
                name="lname" 
            />
        </div>

        <div class="form-field form-checkbox">
            <label>
                <input 
                    type="checkbox" 
                    name="gdpr_consent" 
                    required 
                />
                I consent to receive email communications *
            </label>
        </div>

        <button type="submit">Subscribe</button>
        
        <div class="form-message" style="display: none;"></div>
    </form>
</div>