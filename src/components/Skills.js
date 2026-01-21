import React from 'react';
import { motion } from 'framer-motion';
import { 
  FaCode, 
  FaPalette,
  FaFigma,
  FaHtml5,
  FaJs,
  FaReact,
  FaPhp,
  FaDatabase,
  FaWordpress,
  FaBootstrap,
  FaJava
} from 'react-icons/fa';
import { 
  SiAdobeillustrator, 
  SiMicrosoftoffice, 
  SiCanva,
  SiFramer,
  SiVisualstudiocode
} from 'react-icons/si';
import './Skills.css';

const Skills = () => {
  const technicalSkills = [
    { name: 'Visual Studio Code', icon: <SiVisualstudiocode /> },
    { name: 'Adobe Illustrator', icon: <SiAdobeillustrator /> },
    { name: 'Figma', icon: <FaFigma /> },
    { name: 'HTML/CSS', icon: <FaHtml5 /> },
    { name: 'JavaScript', icon: <FaJs /> },
    { name: 'React.js', icon: <FaReact /> },
    { name: 'PHP', icon: <FaPhp /> },
    { name: 'MySQL', icon: <FaDatabase /> },
    { name: 'WordPress', icon: <FaWordpress /> },
    { name: 'Bootstrap', icon: <FaBootstrap /> },
    { name: 'Microsoft Office', icon: <SiMicrosoftoffice /> },
    { name: 'Canva', icon: <SiCanva /> },
    { name: 'Java', icon: <FaJava /> },
    { name: 'Framer', icon: <SiFramer /> }
  ];

  const softSkills = [
    'Teamwork',
    'Communication',
    'Critical Thinking',
    'Time Management',
    'Creativity',
    'Negotiation'
  ];

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1
      }
    }
  };

  const itemVariants = {
    hidden: { opacity: 0, scale: 0.8 },
    visible: {
      opacity: 1,
      scale: 1,
      transition: {
        duration: 0.4
      }
    }
  };

  return (
    <section className="section skills-section" id="skills">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.6 }}
      >
        <h2 className="section-title">
          <FaCode className="section-icon" />
          Technical Skills
        </h2>
      </motion.div>

      <motion.div
        className="skills-grid"
        variants={containerVariants}
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true }}
      >
        {technicalSkills.map((skill, index) => (
          <motion.div
            key={index}
            className="skill-card"
            variants={itemVariants}
            whileHover={{ 
              scale: 1.05,
              rotate: [0, -2, 2, 0],
              boxShadow: '0 15px 40px rgba(0, 217, 255, 0.2)'
            }}
          >
            <div className="skill-icon">{skill.icon}</div>
            <p className="skill-name">{skill.name}</p>
          </motion.div>
        ))}
      </motion.div>

      <motion.div
        className="soft-skills-section"
        initial={{ opacity: 0, y: 30 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.6, delay: 0.3 }}
      >
        <h3 className="subsection-title">
          <FaPalette className="section-icon" />
          Soft Skills
        </h3>
        <div className="soft-skills-grid">
          {softSkills.map((skill, index) => (
            <motion.div
              key={index}
              className="soft-skill-tag"
              initial={{ opacity: 0, x: -20 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              transition={{ delay: index * 0.1 }}
              whileHover={{ scale: 1.05, backgroundColor: 'rgba(0, 217, 255, 0.2)' }}
            >
              {skill}
            </motion.div>
          ))}
        </div>
      </motion.div>
    </section>
  );
};

export default Skills;

