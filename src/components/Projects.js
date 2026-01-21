import React from 'react';
import { motion } from 'framer-motion';
import { FaRocket, FaExternalLinkAlt } from 'react-icons/fa';
import './Projects.css';

const Projects = () => {
  const projects = [
 {
      title: 'Infora Academy',
      description: 'A modern and interactive educational platform built with React.Js. Features responsive design, intuitive navigation, and comprehensive course management for an enhanced learning experience.',
      tags: ['React.Js', 'Front - End Developer', 'Education'],
      link: 'https://inforaacademy.com/'
    },

     {
      title: 'Happy New Year',
      description: 'A Modern way of Celebrating New Year with interactive animations and countdown timers built using React.Js for an engaging user experience.',
      tags: ['React.Js'],
      link: 'https://github.com/Nuzla6808/Happy-New-Year'
    },

    {
      title: 'Logistic Cargo',
      description: 'A comprehensive cargo ship and logistics management system with intuitive UI for tracking shipments, managing inventory, and optimizing delivery routes.',
      tags: ['UI/UX Design', 'Figma', 'Logistics'],
      link: 'https://www.figma.com/proto/AGWXlAKwjOKMDAYLq029HA/Cargo-Ship?node-id=0-1&t=gg9vrT6CwEkuedIH-1'
    },
    {
      title: 'Event Management System',
      description: 'Evento - A modern event management platform that streamlines event planning, ticketing, and attendee management with a clean and user-friendly interface.',
      tags: ['UI/UX Design', 'Figma', 'Event Management'],
      link: 'https://www.figma.com/proto/hH6PvaL2zxqQaV886njjcd/Evento?node-id=0-1&t=gg9vrT6CwEkuedIH-1'
    },
    {
      title: 'MUVE Passenger App',
      description: 'A sleek mobile application for passengers and drivers, featuring real-time tracking, seamless booking, and intuitive navigation for enhanced mobility experience.',
      tags: ['Mobile Design', 'Figma', 'Transportation'],
      link: 'https://www.figma.com/design/J7RceTh6QjwFuzxjAArmuA/MUVE-DRIVER?node-id=3905-3854&t=6IPjmWv7RnIW71wi-1'
    },
    {
      title: 'Hypemedia Photography',
      description: 'A stunning photography portfolio website built with Cubkit for SLT Competition, showcasing professional photography work with elegant galleries and smooth navigation.',
      tags: ['Web Development', 'Cubkit', 'Photography'],
      link: 'https://hypemediaphotography.sites.cubkit.hostingcub.com'
    },
    {
      title: 'Yuno - Task Manager',
      description: 'A complete redesign of a task management UI kit featuring modern aesthetics, intuitive workflows, and comprehensive component library for productivity applications.',
      tags: ['UI/UX Design', 'Figma', 'Task Management'],
      link: 'https://www.figma.com/proto/jTgGWLzvTeTtbhME2RhP61/Yuno---Task-Manager-UI-Kit?page-id=0%3A1&node-id=11-115&viewport=-2247%2C745%2C0.72&t=DV2v2OahtPZfiGNs-1&scaling=min-zoom&content-scaling=fixed'
    },
    {
      title: 'Sustain Build Consultants',
      description: 'A professional WordPress website for a construction consulting firm, featuring service portfolios, project showcases, and client testimonials with responsive design.',
      tags: ['WordPress', 'Web Development', 'Consulting'],
      link: 'https://sustainbuildconsultants.com'
    },
   
  ];

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.2
      }
    }
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 30 },
    visible: {
      opacity: 1,
      y: 0,
      transition: {
        duration: 0.5
      }
    }
  };

  return (
    <section className="section projects-section" id="projects">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        whileInView={{ opacity: 1, y: 0 }}
        viewport={{ once: true }}
        transition={{ duration: 0.6 }}
      >
        <h2 className="section-title">
          <FaRocket className="section-icon" />
          Featured Projects
        </h2>
      </motion.div>

      <motion.div
        className="projects-grid"
        variants={containerVariants}
        initial="hidden"
        whileInView="visible"
        viewport={{ once: true }}
      >
        {projects.map((project, index) => (
          <motion.div
            key={index}
            className="project-card"
            variants={itemVariants}
            whileHover={{ 
              y: -10,
              boxShadow: '0 20px 60px rgba(0, 217, 255, 0.2)'
            }}
          >
            <div className="project-content">
              <h3 className="project-title">{project.title}</h3>
              <p className="project-description">{project.description}</p>
              <div className="project-tags">
                {project.tags.map((tag, idx) => (
                  <span key={idx} className="project-tag">{tag}</span>
                ))}
              </div>
            </div>
            <motion.a
              href={project.link}
              className="project-link"
              whileHover={{ scale: 1.1 }}
              whileTap={{ scale: 0.9 }}
            >
              <FaExternalLinkAlt />
              View Project
            </motion.a>
          </motion.div>
        ))}
      </motion.div>
    </section>
  );
};

export default Projects;

