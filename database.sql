-- Admin Users Table
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user
INSERT INTO `admin_users` (`id`, `email`, `password`) VALUES
(1, 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password123

-- Profile Table
CREATE TABLE `profile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `introduction` varchar(255) NOT NULL,
  `tagline` text NOT NULL,
  `profile_description` text NOT NULL,
  `contact_email` varchar(255) NOT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default profile data
INSERT INTO `profile` (`id`, `introduction`, `tagline`, `profile_description`, `contact_email`, `phone_number`, `linkedin_url`, `github_url`) VALUES
(1, 'Jane Doe', 'Full-Stack Developer & UI/UX Enthusiast', 'A passionate developer with a knack for creating beautiful, intuitive, and highly functional web applications. My background in both design and engineering allows me to build experiences that are not only robust under the hood but also a delight to use.', 'jane.doe@example.com', '123-456-7890', 'https://linkedin.com/in/janedoe', 'https://github.com/janedoe');

-- Education Table
CREATE TABLE `education` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `institution` varchar(255) NOT NULL,
  `degree` varchar(255) NOT NULL,
  `start_year` int(4) NOT NULL,
  `end_year` int(4) DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample education data
INSERT INTO `education` (`id`, `institution`, `degree`, `start_year`, `end_year`, `description`) VALUES
(1, 'University of Technology', 'B.S. in Computer Science', 2018, 2022, 'Focused on web development, database management, and software engineering principles. Awarded for final year project on reactive web design.'),
(2, 'Design Institute', 'Certificate in UI/UX Design', 2021, 2021, 'Completed an intensive program covering user research, wireframing, prototyping, and visual design.');

-- Experience Table
CREATE TABLE `experience` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample experience data
INSERT INTO `experience` (`id`, `company`, `role`, `start_date`, `end_date`, `description`) VALUES
(1, 'Innovatech Solutions', 'Lead Web Developer', '2022-08-01', NULL, 'Leading the development of client-facing web applications using PHP and modern JavaScript frameworks. Responsible for architectural decisions, code reviews, and mentoring junior developers.'),
(2, 'Creative Agency', 'Junior Frontend Developer', '2021-05-01', '2022-07-31', 'Developed and maintained responsive websites for various clients. Collaborated with designers to translate mockups into pixel-perfect, interactive user interfaces.');

-- Skills Table
CREATE TABLE `skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `proficiency` int(3) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample skills
INSERT INTO `skills` (`id`, `name`, `proficiency`) VALUES
(1, 'PHP', 95),
(2, 'MySQL', 90),
(3, 'JavaScript (ES6+)', 90),
(4, 'CSS3 & Sass', 95),
(5, 'React', 80),
(6, 'Laravel', 85),
(7, 'UI/UX Design', 75);

-- Projects Table
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `tech_stack` varchar(255) NOT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample projects
INSERT INTO `projects` (`id`, `title`, `description`, `tech_stack`, `project_url`, `image_url`) VALUES
(1, 'E-commerce Platform', 'A full-featured e-commerce website with a custom CMS for product management, order tracking, and customer data analysis. Built from the ground up to be scalable and secure.', 'PHP, MySQL, JavaScript, Stripe API', 'https://example-project1.com', NULL),
(2, 'Real-Time Chat App', 'A web-based chat application using WebSockets for instant messaging. Features include private messaging, group chats, and user presence indicators.', 'Node.js, Socket.io, React, MongoDB', 'https://example-project2.com', NULL),
(3, 'Portfolio CMS', 'The very portfolio you are browsing now. A dynamic portfolio website with a complete admin panel for content management, built with pure PHP and MySQL.', 'PHP, MySQL, CSS, JavaScript', 'https://example-project3.com', NULL);
