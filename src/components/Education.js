import React from 'react';
import { motion } from 'framer-motion';
import { FaGraduationCap, FaUniversity, FaCalendarAlt, FaMapMarkerAlt } from 'react-icons/fa';
import './Education.css';

const Education = () => {
  const education = [
    {
      degree: 'Pearson BTEC HND in Computing',
      field: 'Software Engineering',
      institution: 'Solent University',
      location: 'London, UK',
      period: 'Jan 2023 - Mar 2025'
    },
    {
      degree: 'Diploma in Technology',
      field: '',
      institution: 'Metropolitan University',
      location: 'London, UK',
      period: 'Feb 2020 - June 2020'
    }
  ];

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.3
      }
    }
  };

  const itemVariants = {
    hidden: { opacity: 0, x: -50 },
    visible: {
      opacity: 1,
      x: 0,
      transition: {
        duration: 0.6
      }
    }
  };

  return (
    <section className="section education-section" id="education">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.6 }}
      >
        <h2 className="section-title">
          <FaGraduationCap className="section-icon" />
          Education
        </h2>
      </motion.div>

      <motion.div
        className="education-timeline"
        variants={containerVariants}
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true }}
      >
        {education.map((edu, index) => (
          <motion.div
            key={index}
            className="education-card"
            variants={itemVariants}
            whileHover={{ scale: 1.02, boxShadow: '0 15px 50px rgba(123, 104, 238, 0.2)' }}
          >
            <div className="education-icon-wrapper">
              <FaUniversity className="education-icon" />
            </div>
            <div className="education-content">
              <h3 className="education-degree">{edu.degree}</h3>
              {edu.field && <p className="education-field">{edu.field}</p>}
              <div className="education-details">
                <div className="education-institution">
                  <FaUniversity />
                  <span>{edu.institution}</span>
                </div>
                <div className="education-location">
                  <FaMapMarkerAlt />
                  <span>{edu.location}</span>
                </div>
                <div className="education-period">
                  <FaCalendarAlt />
                  <span>{edu.period}</span>
                </div>
              </div>
            </div>
          </motion.div>
        ))}
      </motion.div>
    </section>
  );
};

export default Education;

