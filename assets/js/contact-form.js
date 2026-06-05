/**
 * AJAX Contact Form Handler
 */

document.addEventListener('DOMContentLoaded', () => {
  const contactForm = document.getElementById('contactForm');
  
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const btnText = submitBtn ? submitBtn.querySelector('.btn-text') : null;
      const originalText = btnText ? btnText.textContent : 'Send Message';
      
      // Honeypot field check (if we add one in PHP, we'll name it 'hq_hp_field')
      const honeypot = contactForm.querySelector('[name="hq_hp_field"]');
      if (honeypot && honeypot.value !== '') {
        // Silent block - look like success but do nothing
        if (btnText) btnText.textContent = 'Sent ✓';
        contactForm.reset();
        return;
      }

      // Collect data
      const formData = new FormData(contactForm);
      formData.append('action', 'hq_submit_contact');
      formData.append('nonce', hqContact.nonce);
      
      // Loading State
      if (btnText) {
        btnText.textContent = 'Sending...';
        submitBtn.disabled = true;
      }
      
      // Clean previous messages if any
      const existingMsg = contactForm.querySelector('.form-status-msg');
      if (existingMsg) existingMsg.remove();
      
      fetch(hqContact.ajax_url, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        const msgDiv = document.createElement('div');
        msgDiv.className = 'form-status-msg';
        msgDiv.style.marginTop = '2rem';
        msgDiv.style.fontSize = '1.5rem';
        msgDiv.style.fontWeight = '500';
        
        if (data.success) {
          if (btnText) btnText.textContent = 'Sent ✓';
          msgDiv.style.color = '#36FF12'; // Bright green for success
          msgDiv.textContent = data.data.message || 'Thank you! Your message has been sent.';
          contactForm.appendChild(msgDiv);
          contactForm.reset();
          
          setTimeout(() => {
            if (btnText) btnText.textContent = originalText;
            if (submitBtn) submitBtn.disabled = false;
            msgDiv.remove();
          }, 5000);
        } else {
          if (btnText) btnText.textContent = originalText;
          if (submitBtn) submitBtn.disabled = false;
          msgDiv.style.color = '#ff3b30'; // Red for error
          msgDiv.textContent = data.data.message || 'An error occurred. Please try again.';
          contactForm.appendChild(msgDiv);
        }
      })
      .catch(error => {
        console.error('Error submitting contact form:', error);
        if (btnText) btnText.textContent = originalText;
        if (submitBtn) submitBtn.disabled = false;
        
        const msgDiv = document.createElement('div');
        msgDiv.className = 'form-status-msg';
        msgDiv.style.marginTop = '2rem';
        msgDiv.style.fontSize = '1.5rem';
        msgDiv.style.fontWeight = '500';
        msgDiv.style.color = '#ff3b30';
        msgDiv.textContent = 'A network error occurred. Please check your connection and try again.';
        contactForm.appendChild(msgDiv);
      });
    });
  }
});
