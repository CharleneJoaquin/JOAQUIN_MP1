CREATE DATABASE IF NOT EXISTS mp2_110;
USE mp2_110;

CREATE TABLE `inquiries` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `product` enum('Deskplates and Nameplates','PVC ID and ID Laces','Printing and Binding','Sticker on Acrylic','Plaque','Car Wrapping','T-shirt Printing','Calling Card','Other') NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id)
);

INSERT inquiries (`full_name`, `phone`, `email`, `product`, `message`, `submitted_at`) VALUES
('Charlene Anne', '+639473254880', 'joaquincharleneanne@gmail.com', 'Printing and Binding', 'How much for 50pcs Printing and Binding for school yearbook?', '2026-12-17 02:23:19'),
('Juan Dela Cruz', '09887679574', 'jpdelacruz@up.edu.ph', 'Deskplates and Nameplates', 'how much for deskplate? i want it wood design', '2026-12-18 02:56:31'),
('Maria Dela Cruz', '09392876573', 'mjdelacruz@up.edu.ph', 'PVC ID and ID Laces', 'Hello! is it possible to get only 1pc of custom ID Lace? I have a design in mind but no layout yet', '2026-12-18 05:10:45');