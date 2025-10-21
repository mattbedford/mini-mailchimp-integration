import { registerBlockType } from '@wordpress/blocks';
import './style.scss';

registerBlockType( 'mini-mc/form', {
    title: 'MailChimp Form',
    icon: 'email',
    category: 'widgets',
    
    edit: () => {
        return (
            <div style={{ 
                padding: '20px', 
                border: '2px dashed #ccc', 
                borderRadius: '4px',
                textAlign: 'center' 
            }}>
                <p style={{ fontSize: '16px', margin: '0 0 10px 0' }}>
                    📧 <strong>MailChimp Subscription Form</strong>
                </p>
                <p style={{ fontSize: '14px', color: '#666', margin: 0 }}>
                    <em>(Form displays on frontend)</em>
                </p>
            </div>
        );
    },
    
    save: () => {
        return null; // Dynamic block - PHP handles rendering
    }
} );