import React from 'react';
import { motion } from 'framer-motion';
import { FaEnvelope, FaPhone, FaLinkedin, FaGithub, FaUser, FaPaperPlane } from 'react-icons/fa';
import './Contact.css';

const Contact = () => {
  const contactInfo = [
    {
      icon: <FaEnvelope />,
      label: 'Email',
      value: 'nuzla9445@gmail.com',
      link: 'mailto:nuzla9445@gmail.com'
    },
    {
      icon: <FaPhone />,
      label: 'Phone',
      value: '+94 77 713 6277',
      link: 'tel:+94777136277'
    },
    {
      icon: <FaLinkedin />,
      label: 'LinkedIn',
      value: 'Connect',
      link: 'https://www.linkedin.com/in/nuzla-nawshad'
    },
    {
      icon: <FaGithub />,
      label: 'GitHub',
      value: '@Nuzla6808',
      link: 'https://github.com/Nuzla6808'
    }
  ];

  const references = [
    {
      name: 'Mohammed Rikaz',
      title: 'Senior Software Developer at Minutes UAE',
      phone: '+94 775 223 1014 • +971 55 475 5996'
    }
  ];

  return (
    <section className="section contact-section" id="contact">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.6 }}
      >
        <h2 className="section-title">
          <FaPaperPlane className="section-icon" />
          Get In Touch
        </h2>
        <p className="section-subtitle">
          I'm always open to discussing new projects, creative ideas, or opportunities to be part of your vision.
        </p>
      </motion.div>

      <div className="contact-container">
        <motion.div
          className="contact-info-grid"
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.6, delay: 0.2 }}
        >
          {contactInfo.map((info, index) => (
            <motion.a
              key={index}
              href={info.link}
              target="_blank"
              rel="noopener noreferrer"
              className="contact-card"
              initial={{ opacity: 0, scale: 0.9 }}
              whileInView={{ opacity: 1, scale: 1 }}
              viewport={{ once: true }}
              transition={{ delay: index * 0.1 }}
              whileHover={{ 
                scale: 1.05,
                boxShadow: '0 15px 50px rgba(0, 217, 255, 0.2)'
              }}
            >
              <div className="contact-icon">{info.icon}</div>
              <h3 className="contact-label">{info.label}</h3>
              <p className="contact-value">{info.value}</p>
            </motion.a>
          ))}
        </motion.div>

        <motion.div
          className="references-section"
          initial={{ opacity: 0, y: 30 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.6, delay: 0.4 }}
        >
          <h3 className="subsection-title">
            <FaUser className="section-icon" />
            References
          </h3>
          {references.map((ref, index) => (
            <motion.div
              key={index}
              className="reference-card"
              whileHover={{ scale: 1.02 }}
            >
              <h4 className="reference-name">{ref.name}</h4>
              <p className="reference-title">{ref.title}</p>
              <p className="reference-contact">{ref.phone}</p>
            </motion.div>
          ))}
        </motion.div>
      </div>
    </section>
  );
};

export default Contact;

