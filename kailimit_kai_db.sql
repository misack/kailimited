-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 14, 2026 at 03:00 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kailimit_kai_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `dt_products`
--

CREATE TABLE `dt_products` (
  `id` int NOT NULL,
  `image` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `model` varchar(20) NOT NULL,
  `category` varchar(10) NOT NULL,
  `lotNo` int NOT NULL,
  `specification1` varchar(300) NOT NULL,
  `specification2` varchar(300) NOT NULL,
  `specification3` varchar(300) NOT NULL,
  `specification4` varchar(300) NOT NULL,
  `specification5` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dt_products`
--

INSERT INTO `dt_products` (`id`, `image`, `title`, `model`, `category`, `lotNo`, `specification1`, `specification2`, `specification3`, `specification4`, `specification5`) VALUES
(33, 'images/products/kai_samle.png', 'Citizen CU-1 | Domestic Forward & Backward Type Sewing Machine', 'CU-1', 'domestic', 101, '1250 Stitches/min. when operated on Treadle', 'Quick and smooth operation', 'Forward and reverse stitching over bulky seams and joints', 'Stitch length 5mm Max.', ''),
(34, 'images/products/CITIZEN_CU-2.png', 'Citizen CU-2 | Domestic Zig-Zag Embroidery Sewing Machine', 'citizen CU - 2', 'domestic', 102, 'Especially Designed for Embroidery', 'Single Needle Zig-Zag and Straight Stitch', 'Stitch Width 8mm Max', 'Steel Gears are precisely matched for a smooth and accurate Performance', ''),
(35, 'images/products/CITIZEN_CU-7_3-Thread_OverLock_Sewing_Machine_with_Motor.png', 'Citizen CU-7 | Domestic 3-Thread OverLock Sewing Machine with Motor', 'CU-7', 'domestic', 104, 'Crafted from Heavy duty Steel components', 'Maximum speed is 3300 rpm', 'Typically operated for both general plain seaming and blind stitch hemming', 'Instant stopping and starting', ''),
(36, 'images/products/CITIZEN_CU-8SN_(Single_Needle).png', 'Citizen CU-8SN | Single Needle Portable Bag Closer Sewing Machine', 'Citizen CU-8SN', 'domestic', 105, 'stitch length 6.5mm (fixed)', 'speed 1250 rpm', 'needle type and size: DN x1 #25', 'One thread chain stitch', ''),
(37, 'images/products/CITIZEN_CU-8DN_(Double_Needle).png', 'Citizen CU-8DN | Double Needle Portable Bag Closer Sewing Machine', 'citizen CU - 8 DN', 'domestic', 106, 'stitch length 6.5mm (fixed)', 'speed 1250 rpm', 'needle type and size: DN x1 #25', 'Two thread chain stitch', ''),
(39, 'images/products/CITIZEN_CU-9.png', 'Citizen CU-9 | Single Bed Knitting Machine', '', 'domestic', 107, '200 needles per bed, 4.5mm pitch', 'comes with threads tensioner', 'suitable for 2-5 ply cotton', 'featuring two knobs for growth designs', 'with digital manual thread counter'),
(40, 'images/products/CITIZEN_CU-220_.png', 'Citizen CU-220 | Button Pressing Machine', 'citizen CU - 220', 'domestic', 108, 'With two die set 22L & 30L', 'Gun metal bush for long life', 'Long handle for easy moving', '', ''),
(41, 'images/products/CITIZEN_CU-250.png', 'Citizen CU-250 | Button Pressing Machine', 'Citizen CU-250', 'domestic', 109, 'With two die set 22L & 30L', 'Ideal for production work', 'Also used with pedals', '', ''),
(42, 'images/products/CITIZEN_CU-360.png', 'Citizen CU-360 | Button Pressing Machine', 'Citizen CU - 360', 'domestic', 110, 'For snap-on buttons and eyelets', 'Also used with pedals', 'Ideal for production work ', '', ''),
(43, 'images/products/JUKI.jpg', 'Juki DDL-8900 | Industrial Single Needle Straight Sewing Machine', 'DDL-8900', 'industry', 202, 'Maximum stitch length: 5mm', 'Maximum sewing speed: 5000 rpm', 'Needle Type: DB X 1 #14', 'Presser foot height: 5.5/13mm', ''),
(44, 'images/products/sg_737f.jpg', 'SGGEMSY SG737F | 3-Thread Industrial Overlock Sewing Machine', 'SGGEMSY SG737F', 'industry', 209, 'Maximum speed of 6500 rpm', 'Stitch width 4mm', 'Stitch length 3.6mm', 'Number of needles 1', 'Number of threads 3'),
(45, 'images/products/sg757f.jpg', 'SGGEMSY SG757F | 5-Thread Industrial Overlock Sewing Machine', 'SGGEMSY SG757F', 'industry', 212, 'Maximum speed of 6500 rpm', 'Stitch width 5/8mm', 'Stitch length 3.6mm', 'Number of needles 2', 'Number of threads 5'),
(47, 'images/products/8900.jpg', 'SGGEMSY SG8900B | Industrial Big-Hook Straight Sewing Machine', 'SG8900B', 'industry', 203, 'Stitch Length 8mm', 'The height of the presser foot 6 - 13 mm', 'Sewing speed 5500 rpm', 'Needle Type DPX5 ', 'Needle size: 11-24'),
(48, 'images/products/8900.jpg', 'SGGEMSY SG8900 | Industrial Single Needle Straight Sewing Machine', 'SG8900', 'industry', 201, 'Stitch Length: 8mm', 'Pressure foot height:  5.5/13 mm', 'Maximum speed: 5000 rpm', 'Needle DBx1 #14', ''),
(49, 'images/products/8801e.jpg', 'SGGEMSY SG8801E | Industrial Single Needle Sewing Machine-Direct Drive', 'SG8801E', 'industry', 207, 'Stitch Length 5mm', 'Needle Type DBx1 #14', 'Speed 5000 rpm', 'Direct Drive Motor built-in', 'Needle size: 11-18'),
(50, 'images/products/gemsy-GEM8951E3-Y.png', 'Gemsy GEM8951E3-Y | Industrial Single Needle Sewing Machine-Direct Drive', 'GEM8951E3-Y', 'industry', 206, 'OUT OF STOCK', '', '', '', ''),
(51, 'images/products/gemsy-GEM38.png', 'Gemsy GEM38 | Large Shell Blanket Industrial Overlock Sewing Machine', 'GEM38', 'industry', 233, 'Max sewing speed 1200 rev / min', 'Stitch length 20mm max', 'Stitch width 12mm', 'Needle system 134R', ''),
(52, 'images/products/sg335a.jpg', 'SGGEMSY SG-335A | Single Needle Cylinder Bed Compound Feeding Lockstitch Sewing Machine', 'SG-335A', 'industry', 230, 'Speed 2000 rpm', 'Stitch length 5mm Max', 'Needle DP X 17 #11-24', 'Suitable for Leather goods like handbags & shoes', ''),
(53, 'images/products/singer-20U43.png', 'Singer 20U43 | Industrial Zig-Zag Single Needle Sewing Machine', 'Singer20U43', 'industry', 208, 'Maximum sewing speed 2000 Stitches per minute', 'Stitch length 5mm Max', 'Stitch width 12mm Max', 'Needle type: DPx5 #16', ''),
(55, 'images/products/sg2000s.jpg', 'SGGEMSY SG2000S-2B | Industrial Double-Needle Lockstitch Sewing Machine', 'SG2000S-2B', 'industry', 220, 'Speed 3000 rev/min', 'Stitch length 7mm Max', 'Needle size: 11-24', 'Distance between needles 6.4 mm', 'Split bar, Bigger hooks'),
(60, 'images/products/penguin-PEN550.png', 'Penguin PEN 550 | Steam iron', 'PEN550', 'other', 325, 'Voltage 220V/120V', 'Power 1300W', 'Iron Bottom Plate Hard Alumina', 'Elegant and attractive heat-proof plastic prevents heat from transferring to the hand', ''),
(61, 'images/products/pink-shears.png', 'Tailoring Pinking Shears Scissors', 'Pinking Shear', 'other', 302, 'Good quality', 'Light weight shears with quality stainless steel blades', 'Plastic handles for cutting', 'Recommended for finishing the edges and seams of cloth and other materials', ''),
(62, 'images/products/plastic-scissor-3-in-1.png', '3 in 1 Plastic Handle  Scissors Set', '3in1 Scissor', 'other', 307, 'Titanium bonded blades', 'Corrosion-resistant blades resist tape and glue', '', '', ''),
(63, 'images/products/snap-plier-set.png', 'Snap Fastener Plier Set', 'snap-plier', 'other', 310, '', '', '', '', ''),
(64, 'images/products/tailor-scissor-10in.png', 'Stainless Steel Tailor Scissor', '10\'\'Tailor Scissor', 'other', 301, 'Available in 8\'\', 9\'\', 10\'\', 11\'\' and 12\'\'', 'Super-sharp drop forged stainless steel blades', 'Heavy-duty blade-tension', 'Large handle is comfortable to hold', ''),
(71, 'images/products/eyelet-plier.png', 'EP110 | Eyelet Plier', 'eyelet-plier', 'other', 311, 'Come with a packet of eyelet', 'Material:carbon steel', 'Plating:nickel-plated, chromium-plated', '', ''),
(72, 'images/products/embroidery-sewing-threads.png', 'High Quality Embroidery Sewing Threads', 'embroideryThreads', 'other', 319, '', '', '', '', ''),
(73, 'images/products/SG_737F-15.jpg', 'SGGEMSY SG737F-15 | 3-Thread Industrial Babylock Sewing Machine', 'SGGEMSY SG737F-15', 'industry', 213, 'Maximum speed of 6500 rpm', 'Overedging width 4 mm', 'Single Needle', 'Able to Babylock stitch', 'Number of threads 3'),
(75, 'images/products/sg2000s.jpg', 'SGGEMSY SG2000S-1B | Industrial Double-Needle Lockstitch Sewing Machine', 'SG2000S-1B', 'industry', 219, 'Stitch Length 7mm', 'Speed 2850 rev / min', 'Needle used type DPx5', 'Sewing speed 3000 stitches / min', 'Needle size: 11-24, Big hooks'),
(77, 'images/products/sg_yxp-5.jpg', 'SGGEMSY YXP-5 | Industrial Leather Skiving Machine', 'SGGEMSY YXP-5', 'industry', 231, 'Speed 1200 rpm', 'Skiving width 50 mm Max', 'Knife sharpening clutch', 'Skiving of leather, simulated leather, vinyl, rubber and other similar materials', ''),
(85, 'images/products/cutter.jpg', 'Octa/Gemsy/Cheering RS-100 | Round Knife Electric Cloth Cutting Machine', 'RS-100', 'other', 320, 'Cutting Capacity: 40mm', 'Ideal for all types of materials; cotton, woolen, linen, silk, chemical fiber, canvas, leather, etc', 'Blade Size: 4', '', ''),
(87, 'images/products/gemsy-cutting-machine.png', 'Gemsy GEM85 | Straight Knife Electric Cloth Cutting Machine', 'GEM85', 'other', 321, 'Automatic sharpening system', 'Large power motor with lower noise', 'Flexible and steady operation', 'Large wheeled base for stability', ''),
(90, 'images/products/sewing-machine-motor.png', 'Domestic Sewing Machine Motor with Clutch Pedal', 'sewing-motor', 'other', 308, '90W/100W - 50/60Hz', 'Speed 6000 rpm', '220Volts', 'With clutch pedal and electrical cord', ''),
(91, 'images/products/ruler2.png', 'Tailors Wooden French Curve Ruler', 'curve-ruler', 'other', 315, 'Ruler type - curve', '', '', '', ''),
(95, 'images/products/leather-LP91.png', 'Pro-tech Leather Hole Punch', 'leatherhole-LP91', 'other', 313, 'Made of drop forged steel', 'Povoting jaw ends', 'Auto release feature', 'Ergonomic handles', ''),
(96, 'images/products/ruler.png', 'Tailors Plastic French Curve Ruler/Square', 'curve-ruler/square', 'other', 316, 'Ruler type - curve & square', '', '', '', ''),
(100, 'images/products/Deepak_Black_Plastic_Hip_French_Curve_.png', 'Deepak Black Plastic Hip French Curve', '', 'other', 317, 'ruler type - curve', ' material type - heavy duty plastic', 'large numbers for ease of reading', '', ''),
(101, 'images/products/three.png', 'Singer 3223 Simple | Domestic Zig-Zag Sewing Machine', 'Singer 3223', 'domestic', 114, '4-step built-in automatic buttonholer', '23 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(102, 'images/products/Hingu_Clear_Plastic_Hip_French_Curve_.png', 'Hingu Clear Plastic Hip French Curve', '', 'other', 318, 'ruler type - curve', 'material type; heavy duty plastic', 'large numbers for ease of reading', '', ''),
(103, 'images/products/Janome_423S_.png', 'Janome 423S | Domestic Zig-Zag Sewing Machine', 'Janome 423S', 'domestic', 128, '1-Step Automatic ButtonHoler', '23 Built-in Stitch Designs', 'Automatic needle threader', '0-5mm Stitch Lenght', '0-5mm Sitch Width'),
(104, 'images/products/janome_639x.png', 'Janome 639X  | Domestic Zig-Zag Sewing Machine', 'janome 639x', 'domestic', 129, '4-step built-in automatic buttonholer', '9 Built-in Stitch Designs', '0-5mm stitch length', '0-5mm stitch width', 'Compact design for ease of carrying'),
(105, 'images/products/Janome_726OM_.png', 'Janome 726OM | Domestic Zig-Zag Sewing Machine', 'Janome 726OM', 'domestic', 130, '4 built-in automatic stitch designs', 'Outside Motor assembly', 'Can be manually operated with table', 'Light weight heavy duty plastic', ''),
(106, 'images/products/Janome_777_-_Magnolia.png', 'Janome 777 Magnolia | Domestic Zig-Zag Sewing Machine', 'Janome 777', 'domestic', 131, '4-step built-in automatic buttonholer', '14 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(107, 'images/products/Janome_2212_-_Domestic_Zig-Zag_Sewing_Machine_.png', 'Janome 2212 | Domestic Zig-Zag Sewing Machine', 'Janome 2212', 'domestic', 125, '4-step built-in automatic buttonholer', '12 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(108, 'images/products/Janome_8050_-_Computerized_Zig-Zag_Sewing_Machine_.png', 'Janome 8050 | Computerized Zig-Zag Sewing Machine', 'Janome 8050', 'domestic', 135, '50 built-in Computerized stitch designs', '3 automatic buttonholes', 'stitch length and width 0-7mm', 'automatic needle threader', '15 needle positions'),
(109, 'images/products/Janome_Cherry_12.png', 'Janome Cherry 12 | Domestic Zig-Zag Sewing Machine', 'Janome Cherry 12', 'domestic', 124, '4-step built-in automatic buttonholer', '12 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(110, 'images/products/Janome_DC2014_-_Computerized_Zig-Zag_Sewing_Machine_.png', 'Janome DC2014 | Computerized Zig-Zag Sewing Machine', 'Janome DC2014', 'domestic', 136, '50 built-in Computerized stitch designs', '3 automatic buttonholes', 'stitch length and width 0-7mm', 'automatic needle threader', '15 needle positions'),
(111, 'images/products/Janome_GR-24_.png', 'Janome GR-24 | Domestic Zig-Zag Sewing Machine', 'Janome GR-24', 'domestic', 132, '1-Step Automatic ButtonHoler', '24 Built-in Stitch Designs', 'Automatic needle threader', '0-5mm Stitch Lenght', '0-5mm Sitch Width'),
(113, 'images/products/Janome_MC230E_-_Computerized_Single_Needle_Embroidery_Machine.png', 'Janome MC230E | Fully Computerized Single Needle Embroidery Machine', 'Janome MC230E', 'domestic', 137, 'Built-in computerized embroidery system', 'Embroiders up to 140mm X 140mm', 'USB port for importing designs', 'Auto needle threader', '70+ designs plus 3 fonts, touch screen editing'),
(114, 'images/products/Janome_RE1312_.png', 'Janome RE1312 | Domestic Zig-Zag Sewing Machine', 'Janome RE1312', 'domestic', 133, '4-step built-in automatic buttonholer', '12 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(115, 'images/products/Janome_SUV1122_.png', 'Janome SUV1122  | Domestic Zig-Zag Sewing Machine', 'Janome SUV1122', 'domestic', 134, '1-Step Automatic ButtonHoler', '22 Built-in Stitch Designs', 'Automatic needle threader', '0-5mm Stitch Lenght', '0-5mm Sitch Width'),
(116, 'images/products/M-Cho_PK-100-110_-_Plier_Sets_.png', 'M-Cho PK-100-110 | Plier Sets', 'M-Cho PK-100-110', 'other', 312, 'Snap-on button fastener', 'Eyelet fastener', 'Eyelets included', '', ''),
(117, 'images/products/Mitsuilito_High_Quality_Pinking_Shears_.png', 'Mitsuilito Inox | High Quality Pinking Shears', '', 'other', 303, 'Stainless steel blade', 'Fibre glass handle', 'Size: 9.25', 'Zig-Zag Scissors', ''),
(118, 'images/products/Phlps_PLS-3C_-_Straight_Knife_Electric_Cloth_Cutting_Machine_.png', 'Phlps PLS-3C | Straight Knife Electric Cloth Cutting Machine', 'Phlps PLS-3C', 'other', 322, 'Automatic sharpening system', '3400 rpm high power lower noise motor', 'Large wheeled base for stability', 'Oil window indicator', 'Weight appx; 32 Lb.'),
(119, 'images/products/Pro-Tech_RST-2018_-_Leather_Hole_Punching_Machine_.png', 'Pro-Tech RST-2018 | Leather Hole Punching Machine', 'Pro-Tech RST-2018', 'other', 314, 'pivoting jaw ends', 'ergonomic handles', 'hole sizes: 2.5, 3, 3.5, 4, 4.5, and 5mm', 'auto release feature', ''),
(120, 'images/products/SBT_SC-1017_-_Plastic_Handle_Scissors_.png', 'SBT SC-1017 | Plastic Handle Scissors', 'SBT SC-1017', 'other', 304, 'Stainless steel blades', 'Size: 9', 'High quality finishing', '', ''),
(121, 'images/products/SBT_SC-1447_-_3-in-1_Scissors_.png', 'SBT SC-1447 | 3-in-1 Scissors Set', 'SBT SC-1447', 'other', 305, 'Stainless steel blades', 'Sizes: 1pc-5.5', 'High quality finishing', '', ''),
(122, 'images/products/SBT_SC-20010_-_Plastic_Handle_Scissors_.png', 'SBT SC-20010 | Plastic Handle Scissors', 'SBT SC-20010', 'other', 306, 'Stainless steel blades', 'Size: 9 1/2', 'High quality finishing', '', ''),
(124, 'images/products/1408.jpg', 'Singer 1408 Promise | Domestic Zig-Zag Sewing Machine', 'Singer 1408', 'domestic', 116, '4-step built-in automatic buttonholer', '8 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(125, 'images/products/1409.jpg', 'Singer 1409 Promise | Domestic Zig-Zag Sewing Machine', 'Singer 1409', 'domestic', 117, '4-step built-in automatic buttonholer', '9 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(126, 'images/products/Singer_1412_Promise_.png', 'Singer 1412 Promise | Domestic Zig-Zag Sewing Machine', 'Singer 1412', 'domestic', 118, '4-step built-in automatic buttonholer', '12 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(127, 'images/products/Singer_1507_.png', 'Singer 1507 | Domestic Zig-Zag Sewing Machine', 'Singer 1507', 'domestic', 119, '4-step built-in automatic buttonholer', '7 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(128, 'images/products/Singer_2250_Tradition_.png', 'Singer 2250 Tradition | Domestic Zig-Zag Sewing Machine', 'Singer 2250', 'domestic', 120, '4-step built-in automatic buttonholer', '10 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(129, 'images/products/Singer_3210_Simple_.png', 'Singer 3210 Simple | Domestic Zig-Zag Sewing Machine', 'Singer 3210', 'domestic', 115, '4-step built-in automatic buttonholer', '10 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(130, 'images/products/Singer_3229_Simple_-_Domestic_Zig-Zag_Sewing_Machine_.png', 'Singer 3229 Simple | Domestic Zig-Zag Sewing Machine', 'Singer 3229', 'domestic', 112, '4-step built-in automatic buttonholer', '29 built-in stitch designs', '0-5mm stitch length', '0-5mm stitch width', 'compact design for ease of carrying'),
(131, 'images/products/Singer_6160_Brilliance_-_Computerized_Zig-Zag_Sewing_Machine_.png', 'Singer 6160 Brilliance | Computerized Zig-Zag Sewing Machine', 'Singer 6160', 'domestic', 122, '60 built-in Computerized stitch designs', '4 automatic buttonholes', '0-7mm stitch length and width', '15 needle positions', 'automatic needle threader'),
(132, 'images/products/Singer_6180_Brilliance_-_Computerized_Zig-Zag_Sewing_Machine_.png', 'Singer 6180 Brilliance | Computerized Zig-Zag Sewing Machine', 'Singer 6180', 'domestic', 123, '80 built-in Computerized stitch designs', '6 automatic buttonholes', '0-7mm stitch length and width', '15 needle positions', 'automatic needle threader'),
(133, 'images/products/sg781.jpg', 'SGGEMSY SG781 | Industrial Straight Button Holing Machine', 'SG781', 'industry', 225, 'Semi-Automatic Straight Button Holing', 'Automatic thread trimmer', 'Button hole length - 6.4mm to 20mm', 'Maximum foot lift of 12mm', 'Maximum speed of 3000 rpm'),
(135, 'images/products/sg373.jpg', 'SGGEMSY SG373 | Single Needle Button Attaching Sewing Machine', 'SG373', 'industry', 226, 'Round-shaped flat buttons,  (2-4-holes).', 'Automatic thread trimmer', 'Height of presser foot >9', 'Needle type TQX7 18#-20#', 'Maximum speed of 1500 rpm'),
(136, 'images/products/Yamata_Feiyue_FY-CS1_-_Portable_Steam_Ironing_Board.jpg', 'Feiyue FY-CS1 | Portable Steam Ironing Board', 'Yamata Feiyue FY-CS1', 'other', 326, 'Power: 220V, 50/60Hz, with Ready Light.', 'Built-in Removable Water Tank.', 'Steam/Temp. Control Dials, Fabric Guide.', 'Pressing/Carrying Handle.', 'Ironing Board with Removable Cover.'),
(138, 'images/products/sg1850.jpg', 'SGGEMSY SG1850| Bartacking Machine', 'SG1850', 'industry', 227, 'High Speed Bartack Machine', 'Tack Length: 8-16mm', 'Width of Tack: 1.5-3mm', 'Max Speed: 2300rpm', ''),
(139, 'images/products/cover.jpg', 'Citizen Sewing Machine Cover and Base', 'Citizen', 'other', 309, '', '', '', '', ''),
(140, 'images/products/handy.jpg', 'Senfon | Handy Stitch Sewing Machine', 'Senfon Handy Stitch', 'domestic', 111, 'Sews a durable chain stitch', 'Pre-threaded', 'Seam ripper', 'Needle threader and extra needle included', ''),
(141, 'images/products/8280.jpg', 'Singer 8280 | Domestic Zig-Zag Sewing Machine', 'Singer 8280', 'domestic', 121, '4-step built-in automatic buttonholer', '7 built-in stitch designs', '5mm stitch length and width', 'Compact design for ease of carrying', ''),
(142, 'images/products/3232.jpg', 'Singer Simple 3232 | Domestic Zig-Zag Sewing Machine', 'Singer Simple 3232', 'domestic', 113, 'One-step built-in buttonholer', '32 built-in stitch designs', 'Built-in Automatic needle threader', '5mm stitch length and width', ''),
(143, 'images/products/cu4.jpg', 'Citizen CU-4 | Lockstitch Umbrella Semi-Industrial Sewing Machine', 'Citizen CU-4', 'domestic', 103, 'Capable of speeds of up to 3000 Stitches/min', 'Capable of both manual and motor operation', 'Forward and reverse stitching', 'Quick and smooth operation', ''),
(144, 'images/products/920r_heh.jpg', 'Janome 920R | Domestic Zig-Zag Sewing Machine', 'Janome 920R', 'domestic', 126, '1-step built-in automatic buttonholer', '21 built-in stitch designs', '5mm maximum stitch width', '4mm maximum stitch length', ''),
(145, 'images/products/ceru_22.jpg', 'Janome Cerulean 22 | Domestic Zig-Zag Sewing Machine', 'Janome Cerulean 22', 'domestic', 127, '1-step built-in automatic buttonholer', '22 built-in stitch designs', '5mm maximum stitch width', '4mm maximum stitch length', ''),
(150, 'images/products/0303.jpg', 'SGGEMSY SG0303 | Industrial Heavy Duty Single Needle Straight Sewing Machine', 'SG0303', 'industry', 204, 'Maximum speed 2000 stitches per minute', 'Needle Type: DPx17 #20', 'Stitch Length 8mm', 'Suitable for Medium, Heavy Fabric and Leather', ''),
(151, 'images/products/gem7604.jpg', 'Gemsy GEM7604 | 4-Thread Industrial Overlock Sewing Machine', 'GEM7604', 'industry', 210, 'Maximum speed of 6500 rpm', 'Stitch width 5/8mm', 'Stitch length 3.6mm', 'Number of needles 2', 'Number of threads 4'),
(152, 'images/products/sg140-1.jpg', 'SGGEMSY SG140-1 | Chain Stitch Industrial Embroidery Machine', 'SG140-1', 'industry', 214, '', '', '', '', ''),
(153, 'images/products/sg2000-7.jpg', 'SGGEMSY SG2000-8 | Hemming / Blindstitch Sewing Machine', 'SG2000-8', 'industry', 217, '', '', '', '', ''),
(154, 'images/products/sg2000-5c.jpg', 'SGGEMSY SG2000-5C | Industrial Single Needle Postbed Sewing Machine', 'SG2000-5C', 'industry', 218, 'Needle Type: DPx5 #16', 'Maximum Speed: 2500 rpm', 'Stitch Length: 4mm Max', 'Suitable for Leather goods like handbags & shoes', ''),
(155, 'images/products/SG4404PMD.jpg', 'SGGEMSY SG4404PMD | Cylinder Bed Multi-Needle Sewing Machine with Elastic Attach Device', 'SG4404PMD', 'industry', 228, '4 Needles, 8 Threads', 'Needle Type DVX57 #14', 'Stitch Length 7-17/8', 'Uses: Attach elastic bands to clothes like Jeans, boxers', ''),
(156, 'images/products/cu5.jpg', 'Citizen CU-5 1114-10 | Chain Stitch Industrial Embroidery Machine', 'CU-5 1114-10', 'industry', 215, 'A handle operated machine used for Ornamental Design Stitching on various fabrics', 'It operates with universal Feed Movement and adjustable Needle Plate', 'Clutch motor included', '', ''),
(157, 'images/products/eunsung.jpg', 'EUNSUNG Silver Star | Industrial Steam iron', 'Silver Star', 'other', 323, '', '', '', '', ''),
(158, 'images/products/sg928.jpg', 'SGGEMSY SG928-PL | 3-Needle Feed Off The Arm Machine', 'SG928-PL', 'industry', 229, 'Maximum speed: 3500 rpm', 'Needle type: TVx64 #18-21', 'Stitch length: 6.4mm max', 'Number of needles: 3', 'Suitable for sewing jeans and denim'),
(159, 'images/products/sg8720-50.jpg', 'SGGEMSY SG8720-H | Industrial Double Needle Singlebar Sewing Machine', 'SG8720-H', 'industry', 221, 'Maximum Speed: 3000 rpm', 'Stitch Length: 7mm', '', '', ''),
(160, 'images/products/sg8750.jpg', 'SGGEMSY SG8750-H | Industrial Double Needle Splitbar Sewing Machine', 'SG8750-H', 'industry', 222, '', '', '', '', ''),
(161, 'images/products/sg500b-01.jpg', 'SGGEMSY SG500B-01 | Industrial 3-Needles Flat Bed Interlock Sewing Machine', 'SG500B-01', 'industry', 223, 'High Speed Basic Interlock', 'Maximum speed: 6000 rpm', 'Number of threads: 5', 'Number of needles: 3', ''),
(162, 'images/products/sg500b.jpg', 'SGGEMSY SG500B-02 | Industrial 3-Needles Flat Bed Interlock Sewing Machine', 'SG500B-02', 'industry', 224, 'High speed tape binding interlock', 'Maximum Speed: 6000 rpm', 'Number of threads: 5', 'Number of needles: 3', ''),
(163, 'images/products/cu-10.jpg', 'Citizen CU-10 31K | Leather Shoe Master', 'Citizen CU-10 31K', 'industry', 205, 'Heavy Duty Motor with Foot Pedal / Controller', 'Maximum Speed: 2200 Stitches per minute', 'Suitable for Medium, Heavy Fabric and Leather of up to 6mm thickness', '', ''),
(164, 'images/products/sg2000-8.jpg', 'SGGEMSY SG2000-7 | Hemming / Blindstitch Sewing Machine (Desktop Type)', 'SGGEMSY SG2000-7', 'industry', 216, '', '', '', '', ''),
(165, 'images/products/sg747f.jpg', 'SGGEMSY SG747F | 4-Thread Industrial Overlock Sewing Machine', 'SGGEMSY SG747F', 'industry', 211, 'Maximum speed of 6500 rpm', 'Stitch width 5/8mm', 'Stitch length 3.6mm', 'Number of needles 2', 'Number of threads 4'),
(166, 'images/products/sg808_2.jpg', 'SGGEMSY SG808 | Snap Button Machine', 'SGGEMSY SG808', 'industry', 232, 'Single head semi-automatic button press', 'Created with safety systems to protect the operator’s hands', 'Maximum Speed: 2500 rpm', 'Suitable for attaching attaching buttons on jeans', ''),
(167, 'images/products/control_box.jpg', 'SGGEMSY | Control Box', 'SGGEMSY Control Box', 'other', 327, '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `dt_users`
--

CREATE TABLE `dt_users` (
  `id` int NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dt_users`
--

INSERT INTO `dt_users` (`id`, `username`, `password`) VALUES
(1, 'admin', '2e0991e8efc33c77c6606df94f2cd489ae6f4c37'),
(2, 'admin2', 'f22a0ef671f7fd6551fc6b67e99156da3fdb82fb');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dt_products`
--
ALTER TABLE `dt_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dt_users`
--
ALTER TABLE `dt_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dt_products`
--
ALTER TABLE `dt_products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `dt_users`
--
ALTER TABLE `dt_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
