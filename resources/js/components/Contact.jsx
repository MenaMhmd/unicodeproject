import { useState } from "react";
import "../styles/contact.css";

const contactItems = [
  { label: "Website", value: "unicodeagency.net" },
  { label: "Phone (Egypt)", value: "+20 102 104 9353" },
  { label: "Phone (UAE)", value: "+971 50 929 5938" },
  {
    label: "Egypt Office",
    value:
      "Carrefour CityLight Towers, 5B Entrance, Floor 8, Alexandria, Egypt",
  },
  {
    label: "UAE Office",
    value: "Office M14-03, Hour el Ainz, Dubai, United Arab Emirates",
  },
];

function Contact() {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    message: ''
  });
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitStatus, setSubmitStatus] = useState('');

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setIsSubmitting(true);
    setSubmitStatus('');

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      
      if (!csrfToken) {
        setSubmitStatus('CSRF token not found. Please refresh the page.');
        setIsSubmitting(false);
        return;
      }

      const response = await fetch('/contact/send', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: new URLSearchParams(formData)
      });

      const result = await response.json();

      if (response.ok) {
        setSubmitStatus('Message sent successfully!');
        setFormData({ name: '', email: '', message: '' });
      } else {
        setSubmitStatus(result.error || 'Failed to send message');
      }
    } catch (error) {
      console.error('Contact form error:', error);
      setSubmitStatus('Network error. Please try again.');
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <section id="contact" className="section contact fade-in">
      <div className="container contact__grid">
        <div className="contact__info">
          {/* <p className="contact__eyebrow">Contact</p> */}
          <h2>Contact Us</h2>
          <p>
            Let&apos;s discuss how Uni-Code &amp; Zaintrix WT can help you
            launch or scale your next software initiative.
          </p>
          <ul>
            {contactItems.map((item) => (
              <li key={item.label}>
                <span>{item.label}</span>
                <strong>{item.value}</strong>
              </li>
            ))}
          </ul>
        </div>

        <form className="contact__form" onSubmit={handleSubmit}>
          <label htmlFor="name">Name</label>
          <input
            id="name"
            type="text"
            name="name"
            placeholder="Your name"
            value={formData.name}
            onChange={handleChange}
            required
          />

          <label htmlFor="email">Email</label>
          <input
            id="email"
            type="email"
            name="email"
            placeholder="Your email"
            value={formData.email}
            onChange={handleChange}
            required
          />

          <label htmlFor="message">Message</label>
          <textarea
            id="message"
            name="message"
            rows="5"
            placeholder="Your message"
            value={formData.message}
            onChange={handleChange}
            required
          />

          <button type="submit" className="btn btn--primary" disabled={isSubmitting}>
            {isSubmitting ? 'Sending...' : 'Send Message'}
          </button>

          {submitStatus && (
            <div className={`form-status ${submitStatus.includes('success') ? 'success' : 'error'}`}>
              {submitStatus}
            </div>
          )}
        </form>
      </div>
    </section>
  );
}

export default Contact;
