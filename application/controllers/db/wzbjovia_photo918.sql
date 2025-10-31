-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 16, 2024 at 12:48 PM
-- Server version: 10.6.18-MariaDB-cll-lve
-- PHP Version: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wzbjovia_photo918`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(10) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `bio` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `linkedin` varchar(255) NOT NULL,
  `wa` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `nama`, `bio`, `image`, `email`, `linkedin`, `wa`) VALUES
(3, 'Naufal Abdullah H.W', 'My name is Naufal and I am a 6th semester student of Information Technology at Gunadarma University. Currently exploring Machine Learning, Game Dev, and Blender 3D. Yes I made the project you just saw, if you are interested you can contact me below', '64679e2ea7325_Frame_93_(1).png', 'mrgopal918@gmail.com', 'https://www.linkedin.com/in/naufalahw28', 'belum tau');

-- --------------------------------------------------------

--
-- Table structure for table `main_project`
--

CREATE TABLE `main_project` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `caption` varchar(255) NOT NULL,
  `tanggal_dibuat` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `main_project`
--

INSERT INTO `main_project` (`id`, `image`, `nama`, `caption`, `tanggal_dibuat`) VALUES
(1, '6568ac3711c26_11.png', 'KA Joglosemarkero & DAOP 5  PWT ', 'KA Joglosemarkerto K1 0 10 08 K1 Mild Steel Kaca Pesawat', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `id` int(10) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `caption` varchar(255) NOT NULL,
  `image1` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `image3` varchar(255) NOT NULL,
  `image4` varchar(255) NOT NULL,
  `image5` varchar(255) NOT NULL,
  `image6` varchar(255) NOT NULL,
  `image7` varchar(255) NOT NULL,
  `image8` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`id`, `nama`, `caption`, `image1`, `image2`, `image3`, `image4`, `image5`, `image6`, `image7`, `image8`) VALUES
(44, 'Universitas Gunadarma J1', 'Universitas Gunadarma J1 dibuat menggunakan blender 3.5', 'd76ad978adfa231730fd70861be54b27.png', '705c31023cbf1edb6f40a11d9949a3f8.png', 'ab0ea9845ab6045c3b4751c90dbc6675.png', 'dae36fcbb4bfa17282608d78eb39767d.png', '311e9dcd327e84e76e44f2a6fcdc1ecd.png', '05cb73449b13e795b17b18c5d416e40d.png', 'f881296d0b02eb724a2fa4f8c50a08bd.png', '9c35810943443482575b7a64b4ee2668.png'),
(45, 'My Setup Room', 'Ini adalah setup laptop saya,semua di buat menggunakan blender 3D kecuali model kapal induk diambil dari sketchfab', '7104d43acd940b0cf170ff61b9018483.png', '82aed8af1ae0bfb25f0234b74840bc91.png', '1ba264cba54c0005772a3d1f476a35fb.png', '4c009824233520cfd3e73854fd51cb35.png', 'aa87dab66da8c8c4ae0b84d0647c7a05.png', '0aca6eb830379958e1d2982dacf709ff.png', '2572de03272c544e633726448da3a480.png', 'dc11bb561808603835760b7aee537bfb.png'),
(46, 'Lokomotif CC 203 95 08 ', 'CC 203 95 08  dengan rangkaian KA Joglosemarkerto,dibuat dengan blender 3D,render cycle 500 sample', '1d3dd2ecb27600e34f39b3b5a0ebe516.png', 'abadad6b638cd2c8ba3ac18d30286a75.png', 'ed64b0a814644ea7a9ea25f4e378f7b0.png', '7b8fe2990a21c5ef028d88955fd491f3.png', '25e3f5e58ce144132fc48a2e440c1dc7.png', '85d3745c51a63b2874f11c56fa033753.png', '0c9a981ae912f8624c21874756e73aaa.png', 'bc14696887af2280b8b8f8f58a82be93.png'),
(47, 'Admiral Kuznetsov Aircraft Carrier', 'Admiral Kuznetsov Aircraft Carrier dibuat dengan blender 3.5,Render Cycle 256 sample', '664d917e9d2c8d02ebced107d4d6694b.png', 'ce146888d5c072a34d66c8b0cd1c9c01.png', 'd41a64edb1db6cc5b75972bcb46fd4e0.png', 'e0249d7980f37c9de151f314604943e9.png', 'cbb9b4f5ea8e8361f4ae06181cbe5925.png', 'f34cd586e74658b595088c72ece35512.png', '7d197e9232cb7488dc785654f2ed463a.jpg', '1a753226205c3d1aa7f18b0f68a25685.png'),
(48, 'Bybit Pertamina F1 Racing Team', 'F1 2022 dengan texture livery F1,model scene parking lot dari blenderkit,render cycle 256 sample', '4ae2a04a1ae3821d8f3645ebfe5c38e5.png', '18bebcb117548edd3f30d0181170b94b.png', '79811ecec922092a0b503a4430e93fd9.png', 'e5d1a847d3a9cd61b14e2055c637226d.png', '5c0384300b4e8b51245d952958f202cd.png', '1a39c4db8ffef41af17ad3f9524f954e.png', '34a7761c1196183d078db7cffddcd062.png', 'a63baf3102d3006788e3165970e24c23.png'),
(50, '3D Model request order ', '3D model pel lantai bertenaga dinamo ,dibuat menggunakan blender 3.5,dibuat dalam waktu 1.5 jam,render cycle 128 sample', '056053f4ceefbeacf26946d29b9b272c.png', '2194e61043011fbe955565d0cdc67015.png', '0843eb0a1fd7f1d16a8aa959df1eccf6.png', '4691c0455ba85bbe40d2da488041aa6d.png', 'aef8a16c0b457cb428b5314f4b7465a9.png', '534e7533ec3357a4a16cab82eb8755c1.png', '17088e082ec2e5eeb630b8be0aa5405b.png', 'c487ee9515f7116f5973762b80b79c99.jpg'),
(51, 'Aplikasi Augmented Reality Pengenalan Kereta Api Indonesia Berbasis Android menggunakan Unity dan Vuforia', 'Dibuat menggunakan : blender 3.5, vuforia dan unity 3d', '29d7817af7e9e5ec73788313c48f6897.jpg', '3d37376474863fb7af9c54ab6cbf9d90.jpg', 'ab46ccbb1f9051f2389a0a75f91e8b64.jpg', '34152e752fbb1a4f5afc570fef83ecc1.jpg', '278d614eb853801fb1f33ca529958c86.jpg', '1cdf7819212eedbacf229a75fc2d072e.jpg', 'e06f353d0165eed70d10352f93d42caa.jpg', '03f009d3aecf6f26bfa5260bf395de55.jpg'),
(53, 'Cold War Jet Fighter', '- Lockheed Martin (Messerschmitt) F-104G Starfighter (West German) - General Dynamics F-16 Fighting Falcon C/D Block 25 - Mikoyan Gurevich MiG 21 S (R-13-300)', '26cdba72bf1818c221384f9790c16bef.png', 'b8f1793669e96ecc5f0ba93b8e6a6fee.png', 'd95d248192095c0c6470e8afe44a557c.png', 'd9d22c45fe23090db774a7a2233e4711.png', '819cdf3d75c7a5ff11bd17d785b12672.png', '0daf8ed054249fc16520fee13573ff2e.png', '552debcc91a294f60a0c905371777566.png', '1ec088db28cf0188963a94ec3d00db4e.png'),
(54, 'Mockup Product Diecast Lockheed Martin (Messerschmitt) F-104G Starfighter', 'Dibuat menggunakan Blender 3.6.4, render cycle 128 sample', '36aad3c8260feec3547e934938518d40.png', '5e46c8abb4c06fd434e1283fd1b22aa5.png', 'd01b07bad894dfb7d6ccf1a18bb75358.png', '44b423ca7954f4248c6af69a35d11b76.png', '3b7a575e5f1cd25304dd2acc0a5665d7.png', '736c4618464c8a85bebbdab2b0fd20f2.png', 'fbb590efe805bb4b90bbb507fff04ed7.png', '3f408847c0aaab4d107dcbbcf1527a3f.png'),
(55, 'Jakarta Cyberpunk City', 'Dibuat menggunakan Blender 3.6.5, render cycle 128 sample, berkolaborasi dengan yazid dhiaulhaq ismail', '845b639f4ff726ff6e7071ee2decb52e.png', '1f10dd8568cdc15898953976b629145c.png', '5a6289615756e400c08f0e9704ecf856.png', 'ecd9b05a5a3cbc3636a093861f5c67e0.png', '3409e89ebd5566e4dffb0f6e8d779887.png', '4e178a4929297fbf5038a2b93fb20432.png', '22410a87ae1e3086b681f9799ef293ee.png', 'adeb9bdc4f645088b391a8d7d2fb894a.png'),
(56, 'K1 Mild Steel Stainless Steel & K1 Stainless Steel New Image', 'KA Joglosemarkerto & KA Argo Bromo Anggrek Luxury Sleeper, dibuat menggunakan blender 3.6.5 dan di render di Unreal Engine 5', '2e3b18212ba718572fa5d36182f4f32a.png', '554c0b079731e722911c9dc51bfd20eb.png', '4b6b38a8ee062efb2e27931d8697965a.png', '8a56f5c2ff7e0842859fc3cb74b72a37.png', 'fe7232831b8de7d49db65d812e6bc2fb.png', 'edd2db3a2d0547606e2adbf73a24bec6.png', '12a27777ae307027db6818bc19dda412.png', '04390dadacdb4f4499264254c2801110.png'),
(57, 'Yamaha MT 10 & Yamaha R1M', 'Yamaha MT 10 & Yamaha R1M dibuat menggunakan blender 4.0 ', 'e80a6f445b4d5330c1ce20985f493b4d.png', '3cd1e8b1d691e0fdf1326049200fd5a6.png', 'd85cc59d80546583a7028e320658bdc0.png', '4d4ea79393c55d7da9b92356c2ab19b2.png', 'f0564df1936ee0445f311835a4ead1d3.png', '4c89a75e3392903a4745c6d14613657c.png', '255ece2b8fd3021b096fd9c47ca5c08f.png', '68e7d19c1e264975d4dd3205b15af07d.png'),
(58, 'MRT Jakarta', 'MRT Jakarta dibuat menggunakan blender 3.5', 'e2d2d82d3bacc741ce42411f750932b9.png', '64ce4ed6adbde89e8a00f0d0e86bdb85.png', '3c6c88412577819ac81d7c1eac98b051.png', 'dc6a47716caa4ffd506d303b440dfa19.png', '7e3e6edf02bfbfe316a3e749bf53717f.png', '15d95a881b05708d452950aa09eaa616.png', '831e90bfc112b3b45b36ee30e1166e38.png', 'e7ad5064ab0eed90371fcbd7f347e50c.png'),
(59, 'M4 Cabrine Multi Role : Rifle and LMG Low Poly', 'Dibuat menggunakan blender 3.6.5 dan untuk mengisi waktu ', '69c3cd41d538c00518e6696ab36dc5ca.png', '49ce5a7313fa8ee6116c8ddb997d0144.png', 'f6db54109bbc2ce80d312eade59e9077.png', 'e733acd50e7cd01eed1eca65561d4fee.png', 'cb53eb764f2567856c9329fcdcffe709.png', 'a82ab8041d25dca41dd19e50f36dee5b.png', 'b6ec5a95bf551fa4b0c8fdb5f5a98355.png', '29565dff663fd2450fdb9d6673fbec1a.png'),
(60, 'Kereta Cepat Indonesia China (KCIC) \"Whoosh\" Jakarta Bandung', 'Modelling menggunakan Blender 3D 3.6.5', 'c2dbf662f758d6ba3389f7fd8cfb61e3.png', '5824f1f3f3cad080e84cddeb9b478814.png', '46d97cf9b504dea52d6512bc6e6cc938.png', '4b1172b2357016812309e8c1cfb2bb33.png', '95ee414856de7931625b40d8b5541f60.png', 'c0f426af6ce178cbd8089f9de2a39473.png', '7ef4fe897a34781320619f915d9d6ff9.png', '9d255ada18b1ff8607ffa9a021f9bdcb.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `password`) VALUES
(1, 'naufal', 'mrgopal918@gmail.com', 'Naufalahw_918');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `main_project`
--
ALTER TABLE `main_project`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `main_project`
--
ALTER TABLE `main_project`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
