import React from 'react';
import { motion } from 'framer-motion';
import { FaBriefcase, FaCalendarAlt } from 'react-icons/fa';
import './Experience.css';

const Experience = () => {
  const experiences = [
    {
      title: 'Marketing Manager',
      company: 'Infora Tech',
      period: 'January 2026 - Present',
      responsibilities: [
        'Developing and executing comprehensive marketing strategies to enhance brand visibility',
        'Managing digital marketing campaigns across multiple platforms',
        'Analyzing market trends and customer insights to drive business growth',
        'Collaborating with cross-functional teams to align marketing initiatives with business objectives',
        'Creating engaging content and managing social media presence'
      ]
    },
    {
      title: 'Full Stack Developer',
      company: 'Infora Tech',
      period: 'June 2025 - Present',
      responsibilities: [
        'Developing and maintaining full-stack web applications using modern technologies',
        'Building responsive front-end interfaces with HTML, CSS, JavaScript, and React',
        'Implementing back-end solutions with PHP and MySQL databases',
        'Designing mobile applications and UI/UX prototypes in Figma',
        'Managing the entire development lifecycle from design to deployment'
      ]
    },
    {
      title: 'UX/UI Designer Intern',
      company: 'Muve Mobility (PVT) (LTD)',
      period: 'August 2025 - September 2025',
      responsibilities: [
        'Assisted in creating wireframes, mockups, and prototypes using Figma',
        'Conducted user research and usability testing to gather feedback',
        'Collaborated with senior designers and product teams to translate user needs into intuitive interfaces'
      ]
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
    hidden: { opacity: 0, y: 50 },
    visible: {
      opacity: 1,
      y: 0,
      transition: {
        duration: 0.6
      }
    }
  };

  return (
    <section className="section experience-section" id="experience">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.6 }}
      >
        <h2 className="section-title">
          <FaBriefcase className="section-icon" />
          Professional Experience
        </h2>
      </motion.div>

      <motion.div
        className="experience-timeline"
        variants={containerVariants}
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true }}
      >
        {experiences.map((exp, index) => (
          <motion.div
            key={index}
            className="experience-card"
            variants={itemVariants}
            whileHover={{ scale: 1.02, boxShadow: '0 15px 50px rgba(0, 217, 255, 0.2)' }}
          >
            <div className="experience-header">
              <div>
                <h3 className="experience-title">{exp.title}</h3>
                <p className="experience-company">{exp.company}</p>
              </div>
              <div className="experience-period">
                <FaCalendarAlt />
                <span>{exp.period}</span>
              </div>
            </div>
            <ul className="experience-responsibilities">
              {exp.responsibilities.map((resp, idx) => (
                <li key={idx}>
                  <span className="bullet">▹</span>
                  {resp}
                </li>
              ))}
            </ul>
          </motion.div>
        ))}
      </motion.div>
    </section>
  );
};

export default Experience;

