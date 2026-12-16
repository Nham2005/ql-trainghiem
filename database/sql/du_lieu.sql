-- =====================================================================
-- DỮ LIỆU MẪU – Website đặt lịch trải nghiệm làng nghề "Nét Việt"
-- Dùng cho CSDL ql_trainghiem (chạy SAU file tạo bảng ql_trainghiem.sql)
-- Mốc thời gian giả lập: hôm nay là 08/12/2026
--
-- ⚠ File này XÓA TOÀN BỘ dữ liệu cũ của 15 bảng rồi thêm lại từ đầu.
--
-- TÀI KHOẢN ĐĂNG NHẬP THỬ (mật khẩu đã mã hóa bcrypt, dùng được với Hash::check của Laravel)
--   Mật khẩu chung cho mọi nhân viên : NetViet@2026
--     Mỗi email chỉ thuộc MỘT vai trò: 5 Gmail là nhân viên, 5 email HVNH là khách hàng.
--     Admin     : nplinh315@gmail.com
--     Quản lý   : tuyetmaiyt1@gmail.com, nhamtrinh507@gmail.com
--     Nhân viên : nguyentramy12050@gmail.com, nnlinh1612@gmail.com
--                 (và linh.phan@, tam.ho@netviet.vn – tài khoản ảo)
--     Bị khóa   : trang.ly@netviet.vn
--   Mật khẩu chung cho mọi khách hàng: KhachHang@2026
--     5 email trường HVNH là tài khoản KHÁCH HÀNG (dùng test OTP quên mật khẩu):
--       26a4041702@hvnh.edu.vn (MaKH 1), 26a4041705@ (2), 26a4041712@ (3),
--       26a4041714@ (5), 26a4042122@ (6) – đuôi @hvnh.edu.vn
--     Khách ảo  : giahan@example.com, thanhtung@example.com, ...
--     Bị khóa   : minhkhoi@example.com
--
-- Thống kê: 14 khách hàng, 12 hoạt động, 78 ca, 259 đơn
--   (Đã thanh toán 242 – trong đó đã check-in 85; Chờ thanh toán 1;
--    Chờ hoàn tiền 6; Đã hoàn tiền 6; Đã hủy không hoàn tiền 4),
--   46 đánh giá, 12 tin nhắn, 6 giao dịch hoàn tiền.
-- Ảnh (HinhAnh, AnhGDHoan) chỉ là đường dẫn trong storage/app/public, cần tự chép ảnh thật vào.
-- =====================================================================

SET NAMES utf8mb4;
USE ql_trainghiem;
SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM gd_hoan_tien;
DELETE FROM tin_nhan;
DELETE FROM danh_gia;
DELETE FROM don_dat_lich;
DELETE FROM lich_trai_nghiem;
DELETE FROM hd_trai_nghiem;
DELETE FROM dm_trai_nghiem;
DELETE FROM khuyen_mai;
DELETE FROM tin_tuc;
DELETE FROM dm_tin_tuc;
DELETE FROM dia_diem;
DELETE FROM khach_hang;
DELETE FROM huong_dan_vien;
DELETE FROM nhan_vien;
DELETE FROM vai_tro;
SET FOREIGN_KEY_CHECKS = 1;

-- vai_tro: 3 dòng
INSERT INTO vai_tro (MaVT, TenVT) VALUES
(1, 'Admin'),
(2, 'Quản lý'),
(3, 'Nhân viên');

-- nhan_vien: 8 dòng
INSERT INTO nhan_vien (MaNV, HoTen, MatKhau, Email, SDT, TrangThai, MaVT) VALUES
(1, 'Ninh Phương Linh', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'nplinh315@gmail.com', '0903111222', 'Hoạt động', 1),
(2, 'Trịnh Thị Tuyết Mai', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'tuyetmaiyt1@gmail.com', '0912222333', 'Hoạt động', 2),
(3, 'Trịnh Thị Nhâm', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'nhamtrinh507@gmail.com', '0987444555', 'Hoạt động', 2),
(4, 'Nguyễn Thị Trà My', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'nguyentramy12050@gmail.com', '0934666777', 'Hoạt động', 3),
(5, 'Nguyễn Nhật Linh', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'nnlinh1612@gmail.com', '0961888999', 'Hoạt động', 3),
(6, 'Phan Mỹ Linh', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'linh.phan@netviet.vn', '0905321654', 'Hoạt động', 3),
(7, 'Hồ Minh Tâm', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'tam.ho@netviet.vn', '0938765432', 'Hoạt động', 3),
(8, 'Lý Thu Trang', '$2y$10$xDNgDNKskZroXOgJkDvEH.P7oY3WHawhcU7Z1ecSpz8PBUSLZnA0y', 'trang.ly@netviet.vn', '0977123456', 'Bị khóa', 3);

-- huong_dan_vien: 10 dòng
INSERT INTO huong_dan_vien (MaHDV, TenHDV, SDT, Email, GioiThieu, HinhAnh, TrangThai) VALUES
(1, 'Lê Văn Hòa', '0912456789', 'hoa.le@example.com', 'Nghệ nhân gốm men lam với 25 năm kinh nghiệm tại làng gốm Bát Tràng. Từng tham gia nhiều triển lãm gốm trong và ngoài nước, có kinh nghiệm hướng dẫn khách du lịch và học sinh.', 'hdv/hdv-1.jpg', 'Đang hoạt động'),
(2, 'Phạm Thị Lan', '0903222111', 'lan.pham@example.com', 'Nghệ nhân gốm trẻ, chuyên tổ chức các lớp nặn gốm cho gia đình và trẻ em. Phong cách hướng dẫn vui vẻ, kiên nhẫn.', 'hdv/hdv-2.jpg', 'Đang hoạt động'),
(3, 'Nguyễn Văn Tùng', '0975333444', 'tung.nguyen@example.com', 'Hậu duệ dòng họ làm tranh Đông Hồ, am hiểu kỹ thuật in ván gỗ, làm giấy điệp và pha màu từ nguyên liệu tự nhiên.', 'hdv/hdv-3.jpg', 'Đang hoạt động'),
(4, 'Hoàng Thị Mai', '0935777888', 'mai.hoang@example.com', 'Nghệ nhân chằm nón lá làng Tây Hồ (Huế) với hơn 20 năm trong nghề, chuyên nón bài thơ.', 'hdv/hdv-4.jpg', 'Đang hoạt động'),
(5, 'Trần Thu Hằng', '0914555666', 'hang.tran@example.com', 'Thợ làm đèn lồng lâu năm tại phố cổ Hội An, thành thạo các mẫu đèn lụa truyền thống.', 'hdv/hdv-5.jpg', 'Đang hoạt động'),
(6, 'Giàng Thị Su', '0968999000', 'su.giang@example.com', 'Nghệ nhân dệt thổ cẩm người H''Mông tại bản Cát Cát, hướng dẫn quy trình se lanh, dệt vải và vẽ sáp ong.', 'hdv/hdv-6.jpg', 'Đang hoạt động'),
(7, 'Đỗ Văn Khánh', '0942111333', 'khanh.do@example.com', 'Đầu bếp ẩm thực truyền thống, chuyên hướng dẫn gói bánh chưng, bánh tét và các món ăn ngày Tết.', 'hdv/hdv-7.jpg', 'Đang hoạt động'),
(8, 'Nguyễn Hữu Tâm', '0983222444', 'tam.nguyen@example.com', 'Ông đồ thư pháp chữ Việt và chữ Hán Nôm, nhiều năm cho chữ tại Văn Miếu – Quốc Tử Giám.', 'hdv/hdv-8.jpg', 'Đang hoạt động'),
(9, 'Phùng Thị Nga', '0916333555', 'nga.phung@example.com', 'Nghệ nhân làng quạt Chàng Sơn, chuyên vẽ tranh phong cảnh trên quạt giấy.', 'hdv/hdv-9.jpg', 'Đang hoạt động'),
(10, 'Vương Đình Lực', '0909444666', 'luc.vuong@example.com', 'Nghệ nhân dệt lụa Vạn Phúc, hiện đã nghỉ hướng dẫn để tập trung sản xuất.', 'hdv/hdv-10.jpg', 'Ngừng hoạt động');

-- khach_hang: 14 dòng
INSERT INTO khach_hang (MaKH, HoTen, Email, MatKhau, SDT, TrangThai) VALUES
(1, 'Nguyễn Nhật Linh', '26a4041702@hvnh.edu.vn', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0915813789', 'Hoạt động'),
(2, 'Ninh Phương Linh', '26a4041705@hvnh.edu.vn', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0994188660', 'Hoạt động'),
(3, 'Trịnh Tuyết Mai', '26a4041712@hvnh.edu.vn', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0916631534', 'Hoạt động'),
(4, 'Đỗ Minh Khôi', 'minhkhoi@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0927689986', 'Bị khóa'),
(5, 'Nguyễn Trà My', '26a4041714@hvnh.edu.vn', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0994923724', 'Hoạt động'),
(6, 'Trịnh Thị Nhâm', '26a4042122@hvnh.edu.vn', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0927650465', 'Hoạt động'),
(7, 'Vương Tuấn Kiệt', 'tuankiet@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0952366591', 'Hoạt động'),
(8, 'Hoàng Gia Hân', 'giahan@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0928290604', 'Hoạt động'),
(9, 'Bùi Thanh Tùng', 'thanhtung@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0956309693', 'Hoạt động'),
(10, 'Đinh Khánh Linh', 'khanhlinh@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0956898439', 'Hoạt động'),
(11, 'Mai Xuân Phúc', 'xuanphuc@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0962685440', 'Hoạt động'),
(12, 'Tạ Ngọc Diệp', 'ngocdiep@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0952954339', 'Hoạt động'),
(13, 'Lưu Đức Trí', 'ductri@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0923968925', 'Hoạt động'),
(14, 'Cao Thị Yến', 'thiyen@example.com', '$2y$10$yU7W3tDJkgJdtz.OkEvdzOPVebJguOrDW83/18i5XgxsMmaqSkd3q', '0971126517', 'Hoạt động');

-- dia_diem: 8 dòng
INSERT INTO dia_diem (MaDD, TenTinh, TenDD, MoTa, HinhAnh) VALUES
(1, 'Hà Nội', 'Xưởng gốm Bát Tràng', 'Nằm trong làng gốm Bát Tràng (Gia Lâm), cách trung tâm Hà Nội khoảng 15km. Đi theo đường đê sông Hồng, có bãi gửi xe máy và ô tô ngay trước cổng xưởng.', 'dia-diem/dd-1.jpg'),
(2, 'Bắc Ninh', 'Làng tranh Đông Hồ', 'Thuộc phường Song Hồ, thị xã Thuận Thành. Cách Hà Nội khoảng 35km theo quốc lộ 17. Không gian là nhà cổ của dòng họ làm tranh lâu đời.', 'dia-diem/dd-2.jpg'),
(3, 'Huế', 'Làng nón Tây Hồ', 'Làng nón bên bờ sông Như Ý, cách trung tâm TP Huế 12km. Khách nên đi xe máy hoặc taxi, xưởng có chỗ ngồi thoáng mát.', 'dia-diem/dd-3.jpg'),
(4, 'Lào Cai', 'Bản Cát Cát – Sa Pa', 'Cách trung tâm thị xã Sa Pa khoảng 2km, đi bộ theo đường đá xuống bản. Nên mang giày đế bám và áo ấm vào mùa đông.', 'dia-diem/dd-4.jpg'),
(5, 'Quảng Nam', 'Xưởng đèn lồng Hội An', 'Nằm trong khu phố cổ Hội An, gần chùa Cầu. Khu phố cổ cấm xe máy vào buổi tối, khách gửi xe ở bãi ngoài và đi bộ khoảng 5 phút.', 'dia-diem/dd-5.jpg'),
(6, 'Hà Nội', 'Làng Tranh Khúc', 'Làng nghề bánh chưng nổi tiếng thuộc huyện Thanh Trì. Có sân rộng để gói và luộc bánh ngoài trời.', 'dia-diem/dd-6.jpg'),
(7, 'Hà Nội', 'Văn Miếu – Quốc Tử Giám', 'Khu vực cho chữ nằm trong không gian Văn Miếu, số 58 Quốc Tử Giám, quận Đống Đa. Khách cần mua vé tham quan Văn Miếu riêng.', 'dia-diem/dd-7.jpg'),
(8, 'Hà Nội', 'Làng quạt Chàng Sơn', 'Thuộc huyện Thạch Thất, cách trung tâm Hà Nội khoảng 25km theo đại lộ Thăng Long.', 'dia-diem/dd-8.jpg');

-- dm_trai_nghiem: 6 dòng
INSERT INTO dm_trai_nghiem (MaDM, TenDM, MoTa) VALUES
(1, 'Gốm sứ', 'Trải nghiệm nhào đất, chuốt gốm trên bàn xoay, vẽ men tại các làng gốm truyền thống.'),
(2, 'Tranh dân gian', 'In tranh khắc gỗ, làm giấy điệp và pha màu tự nhiên theo lối tranh Đông Hồ, Hàng Trống.'),
(3, 'Đan lát – Thủ công', 'Chằm nón lá, làm đèn lồng, vẽ quạt giấy và các sản phẩm thủ công mỹ nghệ.'),
(4, 'Dệt may', 'Se sợi, dệt thổ cẩm, dệt lụa và nhuộm chàm cùng nghệ nhân dân tộc.'),
(5, 'Ẩm thực truyền thống', 'Gói bánh chưng, làm bánh cốm và chế biến món ăn ngày Tết cổ truyền.'),
(6, 'Lễ hội – Sự kiện', 'Thư pháp ngày Tết, hội làng và các sự kiện văn hóa theo mùa.');

-- hd_trai_nghiem: 12 dòng
INSERT INTO hd_trai_nghiem (MaTN, TenTN, MoTa, GiaNguoiLon, GiaTreEm, ThoiLuong, HinhAnh, TrangThai, NgayBD, NgayKT, MaDM, MaDD) VALUES
(1, 'Làm gốm Bát Tràng cùng nghệ nhân', 'Trong 3 giờ, bạn được nghệ nhân hướng dẫn nhào đất, chuốt gốm trên bàn xoay và vẽ hoa văn men lam.
Lịch trình: 08:30 đón khách và giới thiệu làng gốm; 09:00 nhào đất, làm quen bàn xoay; 10:00 tự chuốt sản phẩm; 10:45 vẽ hoa văn, khắc tên.
Bao gồm: đất, men, dụng cụ, nung và gửi sản phẩm về nhà sau 7 ngày.
Lưu ý: trẻ em từ 5 tuổi, nên mặc trang phục thoải mái.', 350000, 200000, 180, 'hoat-dong/lam-gom-bat-trang.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 1, 1),
(2, 'Vẽ gốm men lam cho gia đình', 'Hoạt động nhẹ nhàng dành cho gia đình có trẻ nhỏ: tô màu và vẽ hoa văn men lam lên bát, đĩa gốm mộc có sẵn.
Bao gồm: sản phẩm gốm mộc, màu vẽ, nung và gửi về nhà.
Lưu ý: phù hợp trẻ từ 4 tuổi.', 250000, 150000, 120, 'hoat-dong/ve-gom-gia-dinh.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 1, 1),
(3, 'In tranh dân gian Đông Hồ', 'Tìm hiểu quy trình làm giấy điệp, pha màu từ lá chàm, gạch non, sỏi son và tự tay in một bức tranh Đông Hồ bằng ván khắc gỗ.
Bao gồm: giấy điệp, màu, khung tranh mang về.
Lưu ý: tranh cần phơi 30 phút trước khi mang về.', 280000, 150000, 120, 'hoat-dong/in-tranh-dong-ho.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 2, 2),
(4, 'Chằm nón lá xứ Huế', 'Học cách phơi lá, chuốt vành và chằm một chiếc nón lá nhỏ cùng nghệ nhân làng Tây Hồ. Có thể kẹp tranh và thơ để làm nón bài thơ.
Bao gồm: nguyên liệu, nón thành phẩm mang về.', 300000, 180000, 150, 'hoat-dong/cham-non-la-hue.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 3, 3),
(5, 'Dệt thổ cẩm bản Cát Cát', 'Trải nghiệm se lanh, vẽ sáp ong và dệt một dải thổ cẩm nhỏ trên khung dệt truyền thống của người H''Mông.
Bao gồm: nguyên liệu, khăn thổ cẩm thành phẩm, trà nóng.
Lưu ý: đường xuống bản dốc, nên đi giày thể thao.', 450000, 250000, 240, 'hoat-dong/det-tho-cam-cat-cat.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 4, 4),
(6, 'Làm đèn lồng phố cổ Hội An', 'Tự tay uốn khung tre, căng lụa và trang trí một chiếc đèn lồng Hội An, mang về làm quà lưu niệm.
Bao gồm: khung tre, lụa, keo, hộp đựng đèn.
Lưu ý: nên đặt ca chiều để ngắm phố cổ lên đèn sau buổi học.', 250000, 150000, 120, 'hoat-dong/lam-den-long-hoi-an.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 3, 5),
(7, 'Gói bánh chưng ngày Tết', 'Cùng gói bánh chưng vuông bằng khuôn, học cách rửa lá dong, đãi đỗ, ướp thịt và buộc lạt. Bánh được luộc và giao tận nhà ngày hôm sau.
Bao gồm: nguyên liệu cho 2 chiếc bánh/người lớn.', 320000, 180000, 180, 'hoat-dong/goi-banh-chung.jpg', 'Đang mở', '2026-01-01', '2027-02-15', 5, 6),
(8, 'Viết thư pháp cùng ông đồ', 'Làm quen với bút lông, mực tàu và viết một chữ thư pháp tặng người thân. Ông đồ hướng dẫn cách cầm bút và các nét cơ bản.
Bao gồm: giấy dó, bút, mực, khung treo.', 200000, 120000, 90, 'hoat-dong/thu-phap-ong-do.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 6, 7),
(9, 'Vẽ quạt giấy làng Chàng Sơn', 'Vẽ tranh phong cảnh làng quê lên quạt giấy đã dựng khung, tìm hiểu cách làm nan và dán giấy quạt.
Bao gồm: quạt giấy, màu vẽ, túi đựng.', 220000, 130000, 120, 'hoat-dong/ve-quat-chang-son.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 3, 8),
(10, 'Nặn gốm bàn xoay cuối tuần', 'Lớp chuyên sâu cho người lớn muốn tự chuốt hoàn chỉnh 2 sản phẩm trên bàn xoay điện, có nghệ nhân kèm riêng.
Lưu ý: chỉ dành cho người từ 14 tuổi.', 480000, 300000, 210, 'hoat-dong/nan-gom-ban-xoay.jpg', 'Đang mở', '2026-01-01', '2026-12-31', 1, 1),
(11, 'Rước đèn Trung thu phố cổ', 'Làm đèn ông sao và tham gia rước đèn quanh phố cổ Hội An đêm rằm.', 180000, 100000, 120, 'hoat-dong/ruoc-den-trung-thu.jpg', 'Tạm ngưng', '2026-09-01', '2026-09-30', 6, 5),
(12, 'Dệt lụa Vạn Phúc', 'Tìm hiểu nghề dệt lụa trăm năm và tự dệt một mảnh lụa nhỏ trên khung dệt tay.', 400000, 220000, 180, 'hoat-dong/det-lua-van-phuc.jpg', 'Tạm ngưng', '2026-01-01', '2026-12-31', 4, 1);

-- dm_tin_tuc: 4 dòng
INSERT INTO dm_tin_tuc (MaDM, TenDM) VALUES
(1, 'Sự kiện'),
(2, 'Văn hóa'),
(3, 'Cẩm nang'),
(4, 'Câu chuyện nghệ nhân');

-- tin_tuc: 8 dòng
INSERT INTO tin_tuc (MaTT, TenTT, NoiDung, HinhAnh, NgayTao, MaDM, MaNV) VALUES
(1, 'Lễ hội làng nghề Bát Tràng 2026 sắp diễn ra', 'Từ ngày 15 đến 20/12/2026, làng gốm Bát Tràng tổ chức lễ hội làng nghề thường niên với chủ đề "Đất – Lửa – Người".
Du khách được tham quan miễn phí các lò gốm cổ, xem nghệ nhân trình diễn chuốt gốm và tham gia chợ phiên với hơn 80 gian hàng.
Trong thời gian lễ hội, Nét Việt áp dụng mã GOM50K giảm 50.000đ cho các trải nghiệm gốm sứ.', 'tin-tuc/le-hoi-bat-trang.jpg', '2026-12-02 09:30', 1, 2),
(2, 'Ý nghĩa hoa sen trong mỹ thuật truyền thống Việt', 'Hoa sen xuất hiện dày đặc trong kiến trúc đình chùa, gốm men lam và tranh dân gian.
Bài viết giới thiệu các biến thể hoa văn sen qua từng thời kỳ và cách nhận biết chúng trên đồ gốm cổ.', 'tin-tuc/hoa-sen.jpg', '2026-11-28 14:10', 2, 3),
(3, '5 trải nghiệm không thể bỏ lỡ khi đến Hội An', 'Làm đèn lồng, học nấu cao lầu, đạp xe ra làng rau Trà Quế, thả hoa đăng trên sông Hoài và ngắm phố cổ lên đèn.
Nét Việt gợi ý lịch trình một ngày để trọn vẹn cả 5 trải nghiệm.', 'tin-tuc/hoi-an.jpg', '2026-11-20 08:00', 3, 2),
(4, 'Giấy điệp – linh hồn của tranh Đông Hồ', 'Giấy điệp được làm từ vỏ sò điệp nghiền mịn trộn hồ gạo, quét lên giấy dó tạo lớp ánh lấp lánh đặc trưng.
Nghệ nhân Nguyễn Văn Tùng chia sẻ quy trình làm giấy điệp đang dần mai một.', 'tin-tuc/giay-diep.jpg', '2026-11-15 10:45', 2, 3),
(5, 'Những người phụ nữ giữ nghề dệt thổ cẩm Cát Cát', 'Ở bản Cát Cát, nghề dệt thổ cẩm được truyền từ bà sang mẹ, từ mẹ sang con gái.
Câu chuyện của nghệ nhân Giàng Thị Su và hành trình đưa thổ cẩm đến gần hơn với du khách.', 'tin-tuc/tho-cam.jpg', '2026-11-09 16:20', 4, 2),
(6, 'Workshop gói bánh chưng đón Tết 2027', 'Từ 20/12/2026 đến 10/02/2027, Nét Việt mở các ca gói bánh chưng tại làng Tranh Khúc.
Mỗi khách người lớn được gói 2 chiếc bánh, bánh được luộc và giao tận nhà ngày hôm sau.', 'tin-tuc/banh-chung.jpg', '2026-12-05 08:15', 1, 3),
(7, 'Mẹo chọn trải nghiệm phù hợp cho trẻ nhỏ', 'Trẻ dưới 6 tuổi phù hợp với các hoạt động tô vẽ ngắn như vẽ gốm men lam, vẽ quạt giấy.
Trẻ lớn hơn có thể thử chuốt gốm, in tranh hoặc làm đèn lồng cùng bố mẹ.', 'tin-tuc/tre-nho.jpg', '2026-10-30 19:00', 3, 2),
(8, 'Ông đồ và nét chữ ngày xuân', 'Câu chuyện của ông đồ Nguyễn Hữu Tâm với hơn 30 năm cho chữ tại Văn Miếu – Quốc Tử Giám.', 'tin-tuc/ong-do.jpg', '2026-10-22 09:00', 4, 3);

-- khuyen_mai: 6 dòng
INSERT INTO khuyen_mai (MaKM, MaCode, TenKM, LoaiKM, DonToiThieu, GiamToiDa, NgayBD, NgayKT, SoTienGiam, PhanTramGiam, TrangThai, MaNV) VALUES
(1, 'NETVIET15', 'Giảm 15% cho đơn đầu tiên', 'Phần trăm', 300000, 100000, '2026-12-01 00:00:00', '2026-12-31 23:59:59', NULL, 15, 'Đang áp dụng', 2),
(2, 'GIADINH10', 'Ưu đãi gia đình', 'Phần trăm', 1000000, 150000, '2026-10-01 00:00:00', '2026-12-31 23:59:59', NULL, 10, 'Đang áp dụng', 2),
(3, 'GOM50K', 'Tuần lễ gốm Bát Tràng', 'Số tiền cố định', 350000, NULL, '2026-12-15 00:00:00', '2026-12-20 23:59:59', 50000, NULL, 'Đang áp dụng', 3),
(4, 'TET2027', 'Chào Xuân Đinh Mùi', 'Số tiền cố định', 500000, NULL, '2027-01-15 00:00:00', '2027-02-15 23:59:59', 50000, NULL, 'Đang áp dụng', 3),
(5, 'HSSV20', 'Ưu đãi học sinh – sinh viên', 'Phần trăm', 200000, 60000, '2026-09-01 00:00:00', '2026-11-30 23:59:59', NULL, 20, 'Hết hạn', 2),
(6, 'THU2026', 'Mùa thu làng nghề', 'Số tiền cố định', 300000, NULL, '2026-09-15 00:00:00', '2026-11-15 23:59:59', 30000, NULL, 'Hết hạn', 3);

-- lich_trai_nghiem: 78 dòng
INSERT INTO lich_trai_nghiem (MaLich, NgayDienRa, GioBD, SoChoToiDa, TrangThai, MaTN, MaHDV, MaNV, LyDoDoi, MaLichMoi) VALUES
(1, '2026-10-18', '08:30:00', 20, 'Còn chỗ', 1, 1, 2, NULL, NULL),
(2, '2026-10-18', '08:30:00', 12, 'Còn chỗ', 5, 6, 3, NULL, NULL),
(3, '2026-10-18', '08:30:00', 15, 'Còn chỗ', 6, 5, 2, NULL, NULL),
(4, '2026-10-18', '08:30:00', 25, 'Còn chỗ', 8, 8, 2, NULL, NULL),
(5, '2026-10-24', '08:30:00', 12, 'Còn chỗ', 5, 6, 2, NULL, NULL),
(6, '2026-10-24', '14:00:00', 25, 'Còn chỗ', 8, 8, 2, NULL, NULL),
(7, '2026-10-24', '14:00:00', 12, 'Còn chỗ', 9, 9, 2, NULL, NULL),
(8, '2026-10-25', '08:30:00', 25, 'Hết chỗ', 8, 8, 3, NULL, NULL),
(9, '2026-10-31', '08:30:00', 12, 'Còn chỗ', 9, 9, 2, NULL, NULL),
(10, '2026-10-31', '14:00:00', 16, 'Hết chỗ', 2, 2, 2, NULL, NULL),
(11, '2026-10-31', '14:00:00', 10, 'Còn chỗ', 4, 4, 3, NULL, NULL),
(12, '2026-11-01', '08:30:00', 15, 'Còn chỗ', 3, 3, 2, NULL, NULL),
(13, '2026-11-01', '08:30:00', 12, 'Còn chỗ', 5, 6, 2, NULL, NULL),
(14, '2026-11-07', '14:00:00', 16, 'Còn chỗ', 2, 1, 3, NULL, NULL),
(15, '2026-11-07', '14:00:00', 8, 'Còn chỗ', 10, 2, 2, NULL, NULL),
(16, '2026-11-08', '14:00:00', 10, 'Hết chỗ', 4, 4, 3, NULL, NULL),
(17, '2026-11-08', '14:00:00', 12, 'Hết chỗ', 9, 9, 2, NULL, NULL),
(18, '2026-11-08', '14:00:00', 8, 'Hết chỗ', 10, 2, 2, NULL, NULL),
(19, '2026-11-14', '08:30:00', 25, 'Còn chỗ', 8, 8, 3, NULL, NULL),
(20, '2026-11-14', '08:30:00', 12, 'Còn chỗ', 9, 9, 3, NULL, NULL),
(21, '2026-11-14', '14:00:00', 10, 'Còn chỗ', 4, 4, 3, NULL, NULL),
(22, '2026-11-15', '14:00:00', 20, 'Còn chỗ', 1, 1, 3, NULL, NULL),
(23, '2026-11-22', '08:30:00', 20, 'Còn chỗ', 1, 1, 2, NULL, NULL),
(24, '2026-11-22', '08:30:00', 20, 'Còn chỗ', 7, 7, 2, NULL, NULL),
(25, '2026-11-22', '14:00:00', 10, 'Còn chỗ', 4, 4, 2, NULL, NULL),
(26, '2026-11-28', '08:30:00', 15, 'Còn chỗ', 3, 3, 2, NULL, NULL),
(27, '2026-11-28', '08:30:00', 8, 'Còn chỗ', 10, 1, 2, NULL, NULL),
(28, '2026-11-29', '08:30:00', 12, 'Còn chỗ', 5, 6, 2, NULL, NULL),
(29, '2026-12-05', '08:30:00', 20, 'Còn chỗ', 1, 1, 2, NULL, NULL),
(30, '2026-12-05', '08:30:00', 15, 'Hết chỗ', 6, 5, 2, NULL, NULL),
(31, '2026-12-05', '14:00:00', 8, 'Còn chỗ', 10, 2, 3, NULL, NULL),
(32, '2026-12-06', '14:00:00', 15, 'Còn chỗ', 3, 3, 2, NULL, NULL),
(33, '2026-12-06', '14:00:00', 20, 'Còn chỗ', 7, 7, 2, NULL, NULL),
(34, '2026-12-10', '08:30:00', 8, 'Còn chỗ', 10, 1, 3, NULL, NULL),
(35, '2026-12-10', '14:00:00', 10, 'Còn chỗ', 4, 4, 3, NULL, NULL),
(36, '2026-12-12', '14:00:00', 12, 'Còn chỗ', 5, 6, 3, NULL, NULL),
(37, '2026-12-13', '08:30:00', 8, 'Hết chỗ', 10, 1, 3, NULL, NULL),
(38, '2026-12-13', '14:00:00', 15, 'Còn chỗ', 3, 3, 3, NULL, NULL),
(39, '2026-12-13', '14:00:00', 10, 'Hết chỗ', 4, 4, 3, NULL, NULL),
(40, '2026-12-15', '08:30:00', 20, 'Hết chỗ', 1, 1, 3, NULL, NULL),
(41, '2026-12-15', '14:00:00', 15, 'Còn chỗ', 3, 3, 3, NULL, NULL),
(42, '2026-12-15', '14:00:00', 10, 'Còn chỗ', 4, 4, 3, NULL, NULL),
(43, '2026-12-19', '14:00:00', 25, 'Còn chỗ', 8, 8, 2, NULL, NULL),
(44, '2026-12-19', '14:00:00', 8, 'Còn chỗ', 10, 1, 3, NULL, NULL),
(45, '2026-12-20', '08:30:00', 16, 'Còn chỗ', 2, 2, 3, NULL, NULL),
(46, '2026-12-20', '08:30:00', 25, 'Còn chỗ', 8, 8, 3, NULL, NULL),
(47, '2026-12-20', '14:00:00', 20, 'Đã hủy', 1, 2, 3, NULL, NULL),
(48, '2026-12-25', '08:30:00', 20, 'Còn chỗ', 1, 1, 2, NULL, NULL),
(49, '2026-12-25', '08:30:00', 20, 'Còn chỗ', 7, 7, 2, NULL, NULL),
(50, '2026-12-25', '14:00:00', 25, 'Hết chỗ', 8, 8, 2, NULL, NULL),
(51, '2026-12-25', '14:00:00', 12, 'Còn chỗ', 9, 9, 2, NULL, NULL),
(52, '2026-12-25', '14:00:00', 8, 'Hết chỗ', 10, 1, 3, NULL, NULL),
(53, '2026-12-26', '08:30:00', 15, 'Còn chỗ', 3, 3, 2, NULL, NULL),
(54, '2026-12-26', '08:30:00', 10, 'Hết chỗ', 4, 4, 3, NULL, NULL),
(55, '2026-12-26', '08:30:00', 15, 'Còn chỗ', 6, 5, 3, NULL, NULL),
(56, '2026-12-26', '14:00:00', 20, 'Còn chỗ', 7, 7, 2, NULL, NULL),
(57, '2026-12-27', '08:30:00', 20, 'Còn chỗ', 1, 2, 2, NULL, NULL),
(58, '2026-12-27', '08:30:00', 12, 'Còn chỗ', 5, 6, 2, NULL, NULL),
(59, '2026-12-27', '08:30:00', 25, 'Còn chỗ', 8, 8, 2, NULL, NULL),
(60, '2026-12-27', '14:00:00', 16, 'Còn chỗ', 2, 2, 3, NULL, NULL),
(61, '2026-12-27', '14:00:00', 15, 'Còn chỗ', 6, 5, 2, NULL, NULL),
(62, '2026-12-30', '08:30:00', 15, 'Còn chỗ', 3, 3, 2, NULL, NULL),
(63, '2026-12-30', '14:00:00', 20, 'Còn chỗ', 1, 1, 2, NULL, NULL),
(64, '2026-12-30', '14:00:00', 10, 'Còn chỗ', 4, 4, 2, NULL, NULL),
(65, '2027-01-02', '08:30:00', 16, 'Còn chỗ', 2, 2, 3, NULL, NULL),
(66, '2027-01-02', '08:30:00', 15, 'Còn chỗ', 3, 3, 3, NULL, NULL),
(67, '2027-01-02', '08:30:00', 10, 'Còn chỗ', 4, 4, 2, NULL, NULL),
(68, '2027-01-02', '08:30:00', 15, 'Hết chỗ', 6, 5, 3, NULL, NULL),
(69, '2027-01-02', '14:00:00', 20, 'Hết chỗ', 7, 7, 2, NULL, NULL),
(70, '2027-01-03', '08:30:00', 16, 'Hết chỗ', 2, 2, 3, NULL, NULL),
(71, '2027-01-03', '08:30:00', 15, 'Còn chỗ', 6, 5, 3, NULL, NULL),
(72, '2027-01-03', '14:00:00', 25, 'Còn chỗ', 8, 8, 2, NULL, NULL),
(73, '2027-01-05', '08:30:00', 15, 'Hết chỗ', 3, 3, 2, NULL, NULL),
(74, '2027-01-05', '08:30:00', 15, 'Hết chỗ', 6, 5, 2, NULL, NULL),
(75, '2027-01-09', '14:00:00', 20, 'Hết chỗ', 1, 1, 2, NULL, NULL),
(76, '2027-01-09', '14:00:00', 16, 'Còn chỗ', 2, 2, 3, NULL, NULL),
(77, '2027-01-09', '14:00:00', 25, 'Còn chỗ', 8, 8, 3, NULL, NULL),
(78, '2027-01-10', '08:30:00', 12, 'Hết chỗ', 5, 6, 2, NULL, NULL);

-- don_dat_lich: 259 dòng
INSERT INTO don_dat_lich (MaDon, MaVe, MaKH, MaLich, MaKM, SLNguoiLon, SLTreEm, GiaNguoiLon, GiaTreEm, TongTien, ThoiGianDat, GhiChu, TGCheckin, LyDoHuy, ThoiGianTT, TrangThai, MaLichDeXuat, TrangThaiXacNhanDoi) VALUES
(1, 'NV20261018-1925', 6, 4, 6, 3, 1, 200000, 120000, 690000, '2026-09-27 11:08:19', NULL, '2026-10-18 08:21:00', NULL, '2026-09-27 11:10:19', 'Đã thanh toán', NULL, NULL),
(2, 'NV20261018-5660', 10, 4, 5, 2, 0, 200000, 120000, 340000, '2026-09-28 06:13:32', NULL, NULL, NULL, '2026-09-28 06:17:32', 'Đã thanh toán', NULL, NULL),
(3, 'NV20261018-2719', 8, 4, NULL, 3, 1, 200000, 120000, 720000, '2026-09-28 15:38:51', 'Một người ăn chay.', '2026-10-18 08:21:00', NULL, '2026-09-28 15:42:51', 'Đã thanh toán', NULL, NULL),
(4, 'NV20261018-2605', 13, 4, 5, 2, 0, 200000, 120000, 340000, '2026-09-30 04:48:25', NULL, '2026-10-18 08:16:00', NULL, '2026-09-30 04:55:25', 'Đã thanh toán', NULL, NULL),
(5, 'NV20261018-9538', 7, 4, NULL, 1, 2, 200000, 120000, 440000, '2026-09-30 17:34:46', NULL, '2026-10-18 08:17:00', NULL, '2026-09-30 17:42:46', 'Đã thanh toán', NULL, NULL),
(6, 'NV20261018-3029', 14, 4, 5, 2, 1, 200000, 120000, 460000, '2026-10-03 04:15:53', NULL, '2026-10-18 08:27:00', NULL, '2026-10-03 04:19:53', 'Đã thanh toán', NULL, NULL),
(7, 'NV20261018-7920', 11, 1, 5, 3, 1, 350000, 200000, 1190000, '2026-10-03 23:23:09', NULL, NULL, NULL, '2026-10-03 23:31:09', 'Đã thanh toán', NULL, NULL),
(8, 'NV20261018-8656', 11, 3, NULL, 3, 1, 250000, 150000, 900000, '2026-10-07 10:28:27', NULL, NULL, 'Gia đình có việc đột xuất.', '2026-10-07 10:33:27', 'Đã hoàn tiền', NULL, NULL),
(9, 'NV20261024-4119', 6, 6, 5, 3, 0, 200000, 120000, 540000, '2026-10-08 21:25:13', NULL, '2026-10-24 13:40:00', NULL, '2026-10-08 21:26:13', 'Đã thanh toán', NULL, NULL),
(10, 'NV20261025-2204', 14, 8, NULL, 3, 2, 200000, 120000, 840000, '2026-10-09 17:23:51', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', '2026-10-25 08:23:00', NULL, '2026-10-09 17:27:51', 'Đã thanh toán', NULL, NULL),
(11, 'NV20261018-5181', 2, 3, NULL, 4, 1, 250000, 150000, 1150000, '2026-10-10 17:49:28', NULL, '2026-10-18 08:17:00', NULL, '2026-10-10 17:51:28', 'Đã thanh toán', NULL, NULL),
(12, 'NV20261018-0541', 13, 2, NULL, 3, 2, 450000, 250000, 1850000, '2026-10-10 22:59:31', NULL, '2026-10-18 08:22:00', NULL, '2026-10-10 23:00:31', 'Đã thanh toán', NULL, NULL),
(13, 'NV20261018-2116', 8, 2, NULL, 4, 2, 450000, 250000, 2300000, '2026-10-12 16:16:41', NULL, '2026-10-18 08:27:00', NULL, '2026-10-12 16:24:41', 'Đã thanh toán', NULL, NULL),
(14, 'NV20261025-1134', 8, 8, 5, 1, 0, 200000, 120000, 160000, '2026-10-12 21:40:28', NULL, '2026-10-25 08:21:00', NULL, '2026-10-12 21:45:28', 'Đã thanh toán', NULL, NULL),
(15, 'NV20261025-7462', 7, 8, NULL, 1, 2, 200000, 120000, 440000, '2026-10-13 13:43:29', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', '2026-10-25 08:18:00', NULL, '2026-10-13 13:44:29', 'Đã thanh toán', NULL, NULL),
(16, 'NV20261024-4623', 11, 6, NULL, 2, 1, 200000, 120000, 520000, '2026-10-13 13:53:50', NULL, '2026-10-24 13:45:00', NULL, '2026-10-13 13:58:50', 'Đã thanh toán', NULL, NULL),
(17, 'NV20261018-0757', 13, 1, NULL, 2, 0, 350000, 200000, 700000, '2026-10-13 20:22:14', NULL, '2026-10-18 08:13:00', NULL, '2026-10-13 20:28:14', 'Đã thanh toán', NULL, NULL),
(18, 'NV20261018-0958', 2, 1, 5, 1, 2, 350000, 200000, 690000, '2026-10-14 02:27:14', NULL, '2026-10-18 08:13:00', NULL, '2026-10-14 02:34:14', 'Đã thanh toán', NULL, NULL),
(19, 'NV20261025-3887', 3, 8, NULL, 4, 0, 200000, 120000, 800000, '2026-10-14 13:47:13', NULL, '2026-10-25 08:22:00', NULL, '2026-10-14 13:54:13', 'Đã thanh toán', NULL, NULL),
(20, 'NV20261101-7995', 9, 12, NULL, 1, 0, 280000, 150000, 280000, '2026-10-14 19:07:54', NULL, '2026-11-01 08:27:00', NULL, '2026-10-14 19:13:54', 'Đã thanh toán', NULL, NULL),
(21, 'NV20261018-4761', 3, 3, 5, 2, 2, 250000, 150000, 740000, '2026-10-15 20:02:27', NULL, NULL, NULL, '2026-10-15 20:10:27', 'Đã thanh toán', NULL, NULL),
(22, 'NV20261024-2827', 8, 7, NULL, 3, 2, 220000, 130000, 920000, '2026-10-16 02:30:38', 'Cần xuất hóa đơn công ty.', NULL, 'Gia đình có việc đột xuất.', '2026-10-16 02:32:38', 'Đã hoàn tiền', NULL, NULL),
(23, 'NV20261024-1672', 14, 7, 5, 2, 0, 220000, 130000, 380000, '2026-10-16 20:29:11', NULL, '2026-10-24 13:54:00', NULL, '2026-10-16 20:37:11', 'Đã thanh toán', NULL, NULL),
(24, 'NV20261031-4512', 14, 10, NULL, 2, 1, 250000, 150000, 650000, '2026-10-17 02:57:16', NULL, '2026-10-31 13:42:00', NULL, '2026-10-17 03:02:16', 'Đã thanh toán', NULL, NULL),
(25, 'NV20261024-9757', 5, 6, 5, 1, 2, 200000, 120000, 380000, '2026-10-17 04:32:43', NULL, '2026-10-24 13:52:00', NULL, '2026-10-17 04:36:43', 'Đã thanh toán', NULL, NULL),
(26, 'NV20261101-9203', 10, 12, 5, 3, 1, 280000, 150000, 930000, '2026-10-17 23:07:17', NULL, '2026-11-01 08:18:00', NULL, '2026-10-17 23:14:17', 'Đã thanh toán', NULL, NULL),
(27, 'NV20261107-5450', 6, 14, NULL, 1, 2, 250000, 150000, 550000, '2026-10-18 19:58:18', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', '2026-11-07 13:51:00', NULL, '2026-10-18 20:03:18', 'Đã thanh toán', NULL, NULL),
(28, 'NV20261107-6116', 9, 15, NULL, 4, 0, 480000, 300000, 1920000, '2026-10-18 23:35:22', NULL, '2026-11-07 13:54:00', NULL, '2026-10-18 23:40:22', 'Đã thanh toán', NULL, NULL),
(29, 'NV20261108-3032', 9, 16, NULL, 1, 1, 300000, 180000, 480000, '2026-10-19 14:27:42', NULL, '2026-11-08 13:51:00', NULL, '2026-10-19 14:33:42', 'Đã thanh toán', NULL, NULL),
(30, 'NV20261101-5513', 6, 13, 6, 1, 2, 450000, 250000, 920000, '2026-10-19 17:45:53', NULL, '2026-11-01 08:21:00', NULL, '2026-10-19 17:53:53', 'Đã thanh toán', NULL, NULL),
(31, 'NV20261025-8102', 10, 8, NULL, 2, 0, 200000, 120000, 400000, '2026-10-20 04:56:14', NULL, NULL, NULL, '2026-10-20 05:02:14', 'Đã thanh toán', NULL, NULL),
(32, 'NV20261024-1666', 1, 5, NULL, 4, 2, 450000, 250000, 2300000, '2026-10-20 07:45:58', NULL, '2026-10-24 08:23:00', NULL, '2026-10-20 07:49:58', 'Đã thanh toán', NULL, NULL),
(33, 'NV20261031-1723', 12, 10, 5, 4, 2, 250000, 150000, 1240000, '2026-10-20 12:49:46', NULL, '2026-10-31 13:57:00', NULL, '2026-10-20 12:57:46', 'Đã thanh toán', NULL, NULL),
(34, 'NV20261025-8951', 2, 8, NULL, 1, 2, 200000, 120000, 440000, '2026-10-20 13:03:30', NULL, '2026-10-25 08:15:00', NULL, '2026-10-20 13:04:30', 'Đã thanh toán', NULL, NULL),
(35, 'NV20261031-4130', 6, 10, 5, 3, 1, 250000, 150000, 840000, '2026-10-20 14:08:04', NULL, NULL, NULL, '2026-10-20 14:09:04', 'Đã thanh toán', NULL, NULL),
(36, 'NV20261025-3995', 1, 8, 5, 1, 0, 200000, 120000, 160000, '2026-10-21 04:13:40', NULL, '2026-10-25 08:13:00', NULL, '2026-10-21 04:18:40', 'Đã thanh toán', NULL, NULL),
(37, 'NV20261025-5517', 12, 8, NULL, 1, 2, 200000, 120000, 440000, '2026-10-21 08:51:24', NULL, '2026-10-25 08:25:00', NULL, '2026-10-21 08:58:24', 'Đã thanh toán', NULL, NULL),
(38, 'NV20261031-7922', 11, 11, 5, 1, 0, 300000, 180000, 240000, '2026-10-21 21:01:48', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', '2026-10-31 13:49:00', NULL, '2026-10-21 21:02:48', 'Đã thanh toán', NULL, NULL),
(39, 'NV20261024-2083', 3, 7, 5, 2, 0, 220000, 130000, 380000, '2026-10-22 02:27:23', NULL, '2026-10-24 13:45:00', NULL, '2026-10-22 02:32:23', 'Đã thanh toán', NULL, NULL),
(40, 'NV20261108-6645', 7, 16, NULL, 4, 0, 300000, 180000, 1200000, '2026-10-22 07:15:06', NULL, '2026-11-08 13:46:00', NULL, '2026-10-22 07:20:06', 'Đã thanh toán', NULL, NULL),
(41, 'NV20261024-6870', 6, 7, NULL, 2, 1, 220000, 130000, 570000, '2026-10-22 15:56:49', NULL, NULL, NULL, '2026-10-22 16:01:49', 'Đã thanh toán', NULL, NULL),
(42, 'NV20261031-9625', 8, 9, 6, 4, 1, 220000, 130000, 980000, '2026-10-23 08:45:37', NULL, '2026-10-31 08:23:00', NULL, '2026-10-23 08:52:37', 'Đã thanh toán', NULL, NULL),
(43, 'NV20261025-2961', 6, 8, 6, 1, 2, 200000, 120000, 410000, '2026-10-23 13:35:33', NULL, '2026-10-25 08:16:00', NULL, '2026-10-23 13:39:33', 'Đã thanh toán', NULL, NULL),
(44, 'NV20261031-1215', 8, 10, NULL, 1, 2, 250000, 150000, 550000, '2026-10-24 14:21:36', NULL, '2026-10-31 13:57:00', NULL, '2026-10-24 14:23:36', 'Đã thanh toán', NULL, NULL),
(45, 'NV20261108-5505', 9, 17, 6, 4, 2, 220000, 130000, 1110000, '2026-10-26 03:46:29', NULL, NULL, NULL, '2026-10-26 03:48:29', 'Đã thanh toán', NULL, NULL),
(46, 'NV20261108-0029', 11, 18, NULL, 1, 0, 480000, 300000, 480000, '2026-10-26 12:21:00', 'Một người ăn chay.', '2026-11-08 13:50:00', NULL, '2026-10-26 12:28:00', 'Đã thanh toán', NULL, NULL),
(47, 'NV20261115-6742', 3, 22, NULL, 3, 1, 350000, 200000, 1250000, '2026-10-27 01:45:41', NULL, '2026-11-15 13:53:00', NULL, '2026-10-27 01:50:41', 'Đã thanh toán', NULL, NULL),
(48, 'NV20261114-1146', 6, 20, NULL, 2, 0, 220000, 130000, 440000, '2026-10-27 02:59:34', NULL, '2026-11-14 08:16:00', NULL, '2026-10-27 03:03:34', 'Đã thanh toán', NULL, NULL),
(49, 'NV20261107-2118', 10, 14, 5, 2, 1, 250000, 150000, 590000, '2026-10-27 07:19:58', NULL, NULL, NULL, '2026-10-27 07:26:58', 'Đã thanh toán', NULL, NULL),
(50, 'NV20261114-6313', 9, 21, 6, 2, 1, 300000, 180000, 750000, '2026-10-27 13:55:15', NULL, '2026-11-14 13:53:00', NULL, '2026-10-27 13:56:15', 'Đã thanh toán', NULL, NULL),
(51, 'NV20261031-3075', 12, 11, 5, 2, 1, 300000, 180000, 720000, '2026-10-28 21:20:03', 'Cần xuất hóa đơn công ty.', NULL, 'Gia đình có việc đột xuất.', '2026-10-28 21:22:03', 'Đã hoàn tiền', NULL, NULL),
(52, 'NV20261101-8436', 12, 13, 5, 4, 2, 450000, 250000, 2240000, '2026-10-29 09:29:48', NULL, '2026-11-01 08:14:00', NULL, '2026-10-29 09:34:48', 'Đã thanh toán', NULL, NULL),
(53, 'NV20261101-1208', 2, 13, NULL, 2, 0, 450000, 250000, 900000, '2026-10-29 18:46:28', NULL, '2026-11-01 08:20:00', NULL, '2026-10-29 18:50:28', 'Đã thanh toán', NULL, NULL),
(54, 'NV20261107-5927', 9, 14, 5, 2, 1, 250000, 150000, 590000, '2026-10-30 06:32:26', NULL, NULL, NULL, '2026-10-30 06:35:26', 'Đã thanh toán', NULL, NULL),
(55, 'NV20261108-4228', 7, 18, NULL, 1, 0, 480000, 300000, 480000, '2026-10-30 21:52:14', NULL, '2026-11-08 13:50:00', NULL, '2026-10-30 21:53:14', 'Đã thanh toán', NULL, NULL),
(56, 'NV20261114-7592', 13, 20, NULL, 3, 0, 220000, 130000, 660000, '2026-10-31 02:06:03', NULL, '2026-11-14 08:24:00', NULL, '2026-10-31 02:13:03', 'Đã thanh toán', NULL, NULL),
(57, 'NV20261108-5058', 2, 17, 6, 4, 2, 220000, 130000, 1110000, '2026-10-31 21:44:00', NULL, '2026-11-08 13:51:00', NULL, '2026-10-31 21:52:00', 'Đã thanh toán', NULL, NULL),
(58, 'NV20261114-3156', 1, 21, 6, 1, 1, 300000, 180000, 450000, '2026-11-01 00:45:45', NULL, '2026-11-14 13:43:00', NULL, '2026-11-01 00:47:45', 'Đã thanh toán', NULL, NULL),
(59, 'NV20261108-5133', 13, 16, NULL, 4, 0, 300000, 180000, 1200000, '2026-11-01 18:32:58', 'Một người ăn chay.', NULL, NULL, '2026-11-01 18:35:58', 'Đã thanh toán', NULL, NULL),
(60, 'NV20261115-2900', 14, 22, NULL, 4, 2, 350000, 200000, 1800000, '2026-11-02 14:49:14', NULL, '2026-11-15 13:57:00', NULL, '2026-11-02 14:56:14', 'Đã thanh toán', NULL, NULL),
(61, 'NV20261122-3650', 2, 23, NULL, 4, 0, 350000, 200000, 1400000, '2026-11-03 01:56:14', NULL, '2026-11-22 08:25:00', NULL, '2026-11-03 01:58:14', 'Đã thanh toán', NULL, NULL),
(62, 'NV20261114-4110', 7, 19, NULL, 1, 2, 200000, 120000, 440000, '2026-11-03 08:45:33', NULL, '2026-11-14 08:24:00', NULL, '2026-11-03 08:47:33', 'Đã thanh toán', NULL, NULL),
(63, 'NV20261108-1773', 13, 18, 5, 3, 0, 480000, 300000, 1380000, '2026-11-04 08:31:20', NULL, '2026-11-08 13:43:00', NULL, '2026-11-04 08:39:20', 'Đã thanh toán', NULL, NULL),
(64, 'NV20261108-6872', 14, 18, NULL, 3, 0, 480000, 300000, 1440000, '2026-11-04 14:14:29', NULL, '2026-11-08 13:52:00', NULL, '2026-11-04 14:17:29', 'Đã thanh toán', NULL, NULL),
(65, 'NV20261115-2369', 10, 22, NULL, 4, 1, 350000, 200000, 1600000, '2026-11-05 05:36:57', NULL, '2026-11-15 13:53:00', NULL, '2026-11-05 05:43:57', 'Đã thanh toán', NULL, NULL),
(66, 'NV20261107-8619', 11, 14, NULL, 3, 0, 250000, 150000, 750000, '2026-11-06 12:44:36', NULL, '2026-11-07 13:41:00', NULL, '2026-11-06 12:52:36', 'Đã thanh toán', NULL, NULL),
(67, 'NV20261114-3334', 3, 19, NULL, 1, 1, 200000, 120000, 320000, '2026-11-06 15:00:52', 'Một người ăn chay.', '2026-11-14 08:23:00', NULL, '2026-11-06 15:02:52', 'Đã thanh toán', NULL, NULL),
(68, 'NV20261114-9495', 6, 19, NULL, 1, 2, 200000, 120000, 440000, '2026-11-07 07:17:43', NULL, '2026-11-14 08:10:00', NULL, '2026-11-07 07:24:43', 'Đã thanh toán', NULL, NULL),
(69, 'NV20261122-7528', 10, 23, 5, 3, 0, 350000, 200000, 990000, '2026-11-07 14:35:06', NULL, '2026-11-22 08:13:00', NULL, '2026-11-07 14:42:06', 'Đã thanh toán', NULL, NULL),
(70, 'NV20261122-2426', 14, 24, NULL, 2, 1, 320000, 180000, 820000, '2026-11-08 01:04:49', NULL, '2026-11-22 08:24:00', NULL, '2026-11-08 01:12:49', 'Đã thanh toán', NULL, NULL),
(71, 'NV20261115-7717', 2, 22, 6, 1, 1, 350000, 200000, 520000, '2026-11-08 08:15:10', NULL, '2026-11-15 13:56:00', NULL, '2026-11-08 08:16:10', 'Đã thanh toán', NULL, NULL),
(72, 'NV20261122-6799', 1, 23, NULL, 3, 0, 350000, 200000, 1050000, '2026-11-08 09:49:46', NULL, '2026-11-22 08:19:00', NULL, '2026-11-08 09:53:46', 'Đã thanh toán', NULL, NULL),
(73, 'NV20261129-1574', 12, 28, 6, 2, 2, 450000, 250000, 1370000, '2026-11-08 20:00:52', NULL, '2026-11-29 08:22:00', NULL, '2026-11-08 20:03:52', 'Đã thanh toán', NULL, NULL),
(74, 'NV20261114-8194', 13, 19, NULL, 1, 2, 200000, 120000, 440000, '2026-11-09 01:24:59', NULL, '2026-11-14 08:14:00', NULL, '2026-11-09 01:30:59', 'Đã thanh toán', NULL, NULL),
(75, 'NV20261128-5696', 12, 26, 5, 4, 1, 280000, 150000, 1210000, '2026-11-10 23:46:50', NULL, '2026-11-28 08:10:00', NULL, '2026-11-10 23:49:50', 'Đã thanh toán', NULL, NULL),
(76, 'NV20261128-9326', 7, 27, NULL, 4, 0, 480000, 300000, 1920000, '2026-11-11 11:51:19', NULL, '2026-11-28 08:15:00', NULL, '2026-11-11 11:56:19', 'Đã thanh toán', NULL, NULL),
(77, 'NV20261128-5282', 8, 26, NULL, 3, 1, 280000, 150000, 990000, '2026-11-13 22:21:35', 'Cần xuất hóa đơn công ty.', '2026-11-28 08:21:00', NULL, '2026-11-13 22:24:35', 'Đã thanh toán', NULL, NULL),
(78, 'NV20261128-5740', 3, 27, NULL, 1, 0, 480000, 300000, 480000, '2026-11-14 11:20:51', NULL, '2026-11-28 08:11:00', NULL, '2026-11-14 11:23:51', 'Đã thanh toán', NULL, NULL),
(79, 'NV20261205-4812', 6, 31, NULL, 2, 0, 480000, 300000, 960000, '2026-11-15 05:23:51', NULL, '2026-12-05 13:46:00', NULL, '2026-11-15 05:30:51', 'Đã thanh toán', NULL, NULL),
(80, 'NV20261122-8687', 9, 23, NULL, 1, 0, 350000, 200000, 350000, '2026-11-15 19:29:18', NULL, '2026-11-22 08:17:00', NULL, '2026-11-15 19:33:18', 'Đã thanh toán', NULL, NULL),
(81, 'NV20261122-1125', 5, 23, 5, 1, 2, 350000, 200000, 690000, '2026-11-16 22:22:03', NULL, '2026-11-22 08:18:00', NULL, '2026-11-16 22:28:03', 'Đã thanh toán', NULL, NULL),
(82, 'NV20261205-8098', 10, 29, NULL, 1, 0, 350000, 200000, 350000, '2026-11-17 07:15:33', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', '2026-12-05 08:10:00', NULL, '2026-11-17 07:18:33', 'Đã thanh toán', NULL, NULL),
(83, 'NV20261122-6176', 6, 24, NULL, 2, 0, 320000, 180000, 640000, '2026-11-17 13:13:05', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', '2026-11-22 08:11:00', NULL, '2026-11-17 13:17:05', 'Đã thanh toán', NULL, NULL),
(84, 'NV20261219-3192', 13, 43, NULL, 1, 0, 200000, 120000, 200000, '2026-11-18 12:01:06', NULL, NULL, NULL, '2026-11-18 12:04:06', 'Đã thanh toán', NULL, NULL),
(85, 'NV20261226-1869', 5, 55, 5, 1, 0, 250000, 150000, 200000, '2026-11-18 16:20:19', NULL, NULL, NULL, '2026-11-18 16:26:19', 'Đã thanh toán', NULL, NULL),
(86, 'NV20270102-0851', 10, 68, NULL, 4, 2, 250000, 150000, 1300000, '2026-11-18 18:02:02', NULL, NULL, NULL, '2026-11-18 18:03:02', 'Đã thanh toán', NULL, NULL),
(87, 'NV20261225-7078', 3, 50, NULL, 2, 0, 200000, 120000, 400000, '2026-11-18 18:03:08', NULL, NULL, NULL, '2026-11-18 18:04:08', 'Đã thanh toán', NULL, NULL),
(88, 'NV20270109-2058', 7, 75, NULL, 3, 1, 350000, 200000, 1250000, '2026-11-18 18:17:25', NULL, NULL, NULL, '2026-11-18 18:21:25', 'Đã thanh toán', NULL, NULL),
(89, 'NV20261206-8718', 14, 32, 2, 4, 0, 280000, 150000, 1008000, '2026-11-18 21:37:25', 'Cần xuất hóa đơn công ty.', '2026-12-06 13:53:00', NULL, '2026-11-18 21:44:25', 'Đã thanh toán', NULL, NULL),
(90, 'NV20261227-7443', 11, 59, 5, 1, 1, 200000, 120000, 260000, '2026-11-19 08:20:29', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-11-19 08:25:29', 'Đã thanh toán', NULL, NULL),
(91, 'NV20270102-3208', 10, 66, NULL, 2, 0, 280000, 150000, 560000, '2026-11-19 08:36:11', NULL, NULL, NULL, '2026-11-19 08:38:11', 'Đã thanh toán', NULL, NULL),
(92, 'NV20261122-5112', 3, 23, 5, 2, 0, 350000, 200000, 640000, '2026-11-19 09:26:56', NULL, '2026-11-22 08:13:00', NULL, '2026-11-19 09:32:56', 'Đã thanh toán', NULL, NULL),
(93, 'NV20261213-1320', 12, 39, 5, 2, 2, 300000, 180000, 900000, '2026-11-19 10:23:44', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-11-19 10:30:44', 'Đã thanh toán', NULL, NULL),
(94, 'NV20270102-6458', 1, 69, 5, 1, 1, 320000, 180000, 440000, '2026-11-19 22:54:47', NULL, NULL, NULL, '2026-11-19 22:56:47', 'Đã thanh toán', NULL, NULL),
(95, 'NV20270109-8067', 14, 77, 5, 1, 0, 200000, 120000, 160000, '2026-11-20 00:01:08', NULL, NULL, NULL, '2026-11-20 00:05:08', 'Đã thanh toán', NULL, NULL),
(96, 'NV20261213-2419', 11, 37, NULL, 1, 0, 480000, 300000, 480000, '2026-11-20 01:48:05', NULL, NULL, NULL, '2026-11-20 01:49:05', 'Đã thanh toán', NULL, NULL),
(97, 'NV20270109-3490', 13, 76, 2, 4, 2, 250000, 150000, 1170000, '2026-11-20 05:37:24', NULL, NULL, NULL, '2026-11-20 05:42:24', 'Đã thanh toán', NULL, NULL),
(98, 'NV20261129-4047', 13, 28, NULL, 3, 0, 450000, 250000, 1350000, '2026-11-20 05:55:09', NULL, '2026-11-29 08:27:00', NULL, '2026-11-20 06:03:09', 'Đã thanh toán', NULL, NULL),
(99, 'NV20270105-2697', 9, 73, NULL, 1, 0, 280000, 150000, 280000, '2026-11-20 07:10:19', NULL, NULL, NULL, '2026-11-20 07:17:19', 'Đã thanh toán', NULL, NULL),
(100, 'NV20261225-4813', 10, 51, 5, 1, 0, 220000, 130000, 176000, '2026-11-20 08:50:34', 'Một người ăn chay.', NULL, NULL, '2026-11-20 08:57:34', 'Đã thanh toán', NULL, NULL),
(101, 'NV20261225-7029', 9, 50, 5, 1, 2, 200000, 120000, 380000, '2026-11-20 10:06:35', NULL, NULL, NULL, '2026-11-20 10:12:35', 'Đã thanh toán', NULL, NULL),
(102, 'NV20261210-4964', 7, 35, NULL, 1, 0, 300000, 180000, 300000, '2026-11-20 10:06:50', NULL, NULL, NULL, '2026-11-20 10:07:50', 'Đã thanh toán', NULL, NULL),
(103, 'NV20270103-1645', 8, 70, 5, 2, 2, 250000, 150000, 740000, '2026-11-20 11:08:57', NULL, NULL, NULL, '2026-11-20 11:10:57', 'Đã thanh toán', NULL, NULL),
(104, 'NV20261213-4130', 7, 39, NULL, 1, 0, 300000, 180000, 300000, '2026-11-20 13:18:37', NULL, NULL, NULL, '2026-11-20 13:25:37', 'Đã thanh toán', NULL, NULL),
(105, 'NV20270109-7536', 8, 75, 5, 2, 1, 350000, 200000, 840000, '2026-11-20 13:38:49', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', NULL, NULL, '2026-11-20 13:45:49', 'Đã thanh toán', NULL, NULL),
(106, 'NV20261227-8963', 10, 60, 5, 1, 1, 250000, 150000, 340000, '2026-11-20 16:49:42', NULL, NULL, NULL, '2026-11-20 16:51:42', 'Đã thanh toán', NULL, NULL),
(107, 'NV20261230-2938', 11, 62, NULL, 2, 0, 280000, 150000, 560000, '2026-11-20 17:43:55', NULL, NULL, NULL, '2026-11-20 17:47:55', 'Đã thanh toán', NULL, NULL),
(108, 'NV20261220-2415', 6, 46, 5, 3, 1, 200000, 120000, 660000, '2026-11-20 21:30:50', NULL, NULL, NULL, '2026-11-20 21:38:50', 'Đã thanh toán', NULL, NULL),
(109, 'NV20270102-0167', 2, 66, 5, 1, 1, 280000, 150000, 370000, '2026-11-20 23:10:50', NULL, NULL, NULL, '2026-11-20 23:17:50', 'Đã thanh toán', NULL, NULL),
(110, 'NV20261225-0814', 8, 50, NULL, 3, 0, 200000, 120000, 600000, '2026-11-21 01:19:30', NULL, NULL, NULL, '2026-11-21 01:20:30', 'Đã thanh toán', NULL, NULL),
(111, 'NV20261226-2301', 11, 56, 5, 2, 1, 320000, 180000, 760000, '2026-11-21 03:37:47', NULL, NULL, NULL, '2026-11-21 03:41:47', 'Đã thanh toán', NULL, NULL),
(112, 'NV20261213-4662', 10, 38, 5, 2, 2, 280000, 150000, 800000, '2026-11-21 05:01:38', NULL, NULL, NULL, '2026-11-21 05:07:38', 'Đã thanh toán', NULL, NULL),
(113, 'NV20270109-4035', 2, 75, 2, 4, 1, 350000, 200000, 1450000, '2026-11-21 06:16:49', NULL, NULL, NULL, '2026-11-21 06:22:49', 'Đã thanh toán', NULL, NULL),
(114, 'NV20270109-6442', 1, 77, 5, 1, 1, 200000, 120000, 260000, '2026-11-21 07:36:07', NULL, NULL, NULL, '2026-11-21 07:39:07', 'Đã thanh toán', NULL, NULL),
(115, 'NV20261122-0806', 5, 25, NULL, 4, 2, 300000, 180000, 1560000, '2026-11-21 10:15:20', 'Một người ăn chay.', '2026-11-22 13:57:00', NULL, '2026-11-21 10:16:20', 'Đã thanh toán', NULL, NULL),
(116, 'NV20261129-7300', 8, 28, NULL, 2, 0, 450000, 250000, 900000, '2026-11-21 12:02:35', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', '2026-11-29 08:27:00', NULL, '2026-11-21 12:10:35', 'Đã thanh toán', NULL, NULL),
(117, 'NV20261226-3720', 8, 53, 5, 1, 2, 280000, 150000, 520000, '2026-11-21 13:42:43', NULL, NULL, NULL, '2026-11-21 13:45:43', 'Đã thanh toán', NULL, NULL),
(118, 'NV20261225-4802', 8, 48, 5, 3, 0, 350000, 200000, 990000, '2026-11-21 16:49:30', NULL, NULL, 'Trùng lịch công tác.', '2026-11-21 16:52:30', 'Chờ hoàn tiền', NULL, NULL),
(119, 'NV20261215-4767', 10, 42, NULL, 2, 2, 300000, 180000, 960000, '2026-11-21 20:08:07', NULL, NULL, NULL, '2026-11-21 20:15:07', 'Đã thanh toán', NULL, NULL),
(120, 'NV20270105-5653', 8, 74, NULL, 2, 2, 250000, 150000, 800000, '2026-11-21 20:48:39', NULL, NULL, NULL, '2026-11-21 20:50:39', 'Đã thanh toán', NULL, NULL),
(121, 'NV20261206-4240', 9, 33, NULL, 2, 2, 320000, 180000, 1000000, '2026-11-21 22:46:26', NULL, '2026-12-06 13:42:00', NULL, '2026-11-21 22:47:26', 'Đã thanh toán', NULL, NULL),
(122, 'NV20261225-6964', 1, 50, 5, 3, 0, 200000, 120000, 540000, '2026-11-22 02:34:53', NULL, NULL, NULL, '2026-11-22 02:41:53', 'Đã thanh toán', NULL, NULL),
(123, 'NV20261226-2364', 5, 54, 2, 4, 0, 300000, 180000, 1080000, '2026-11-22 03:37:41', NULL, NULL, NULL, '2026-11-22 03:39:41', 'Đã thanh toán', NULL, NULL),
(124, 'NV20261227-1121', 6, 60, 5, 3, 0, 250000, 150000, 690000, '2026-11-22 05:15:16', NULL, NULL, NULL, '2026-11-22 05:23:16', 'Đã thanh toán', NULL, NULL),
(125, 'NV20261220-7811', 8, 47, NULL, 3, 0, 350000, 200000, 1050000, '2026-11-22 07:47:49', NULL, NULL, 'Đơn vị hủy ca: nghệ nhân bận tham gia triển lãm gốm, Nét Việt hoàn 100% tiền vé.', '2026-11-22 07:50:49', 'Chờ hoàn tiền', NULL, NULL),
(126, 'NV20261225-7858', 13, 50, 5, 4, 1, 200000, 120000, 860000, '2026-11-22 09:12:07', NULL, NULL, NULL, '2026-11-22 09:20:07', 'Đã thanh toán', NULL, NULL),
(127, 'NV20261215-7445', 9, 42, NULL, 1, 2, 300000, 180000, 660000, '2026-11-22 10:49:46', NULL, NULL, NULL, '2026-11-22 10:56:46', 'Đã thanh toán', NULL, NULL),
(128, 'NV20261205-9668', 6, 29, NULL, 4, 1, 350000, 200000, 1600000, '2026-11-22 10:57:54', NULL, '2026-12-05 08:14:00', NULL, '2026-11-22 11:00:54', 'Đã thanh toán', NULL, NULL),
(129, 'NV20261212-4520', 13, 36, 2, 3, 0, 450000, 250000, 1215000, '2026-11-22 18:26:48', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-11-22 18:33:48', 'Đã thanh toán', NULL, NULL),
(130, 'NV20261205-7548', 9, 31, 5, 1, 0, 480000, 300000, 420000, '2026-11-22 19:34:30', 'Một người ăn chay.', '2026-12-05 13:54:00', NULL, '2026-11-22 19:38:30', 'Đã thanh toán', NULL, NULL),
(131, 'NV20261227-9531', 5, 61, 5, 3, 0, 250000, 150000, 690000, '2026-11-22 23:58:27', NULL, NULL, NULL, '2026-11-23 00:05:27', 'Đã thanh toán', NULL, NULL),
(132, 'NV20270103-4686', 1, 71, 5, 1, 2, 250000, 150000, 490000, '2026-11-23 03:36:23', NULL, NULL, NULL, '2026-11-23 03:39:23', 'Đã thanh toán', NULL, NULL),
(133, 'NV20270109-5957', 11, 77, NULL, 4, 2, 200000, 120000, 1040000, '2026-11-23 08:01:19', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-11-23 08:02:19', 'Đã thanh toán', NULL, NULL),
(134, 'NV20270103-8284', 10, 70, 5, 4, 0, 250000, 150000, 940000, '2026-11-23 08:55:28', NULL, NULL, NULL, '2026-11-23 09:01:28', 'Đã thanh toán', NULL, NULL),
(135, 'NV20261205-2147', 5, 30, NULL, 2, 1, 250000, 150000, 650000, '2026-11-23 10:18:11', NULL, '2026-12-05 08:26:00', NULL, '2026-11-23 10:19:11', 'Đã thanh toán', NULL, NULL),
(136, 'NV20261215-8077', 2, 40, NULL, 1, 0, 350000, 200000, 350000, '2026-11-23 15:05:04', NULL, NULL, NULL, '2026-11-23 15:07:04', 'Đã thanh toán', NULL, NULL),
(137, 'NV20261225-3797', 10, 49, 5, 2, 1, 320000, 180000, 760000, '2026-11-23 17:04:54', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-11-23 17:11:54', 'Đã thanh toán', NULL, NULL),
(138, 'NV20261213-1700', 9, 37, 5, 2, 0, 480000, 300000, 900000, '2026-11-23 23:07:52', 'Một người ăn chay.', NULL, NULL, '2026-11-23 23:12:52', 'Đã thanh toán', NULL, NULL),
(139, 'NV20261226-6261', 3, 55, 5, 3, 0, 250000, 150000, 690000, '2026-11-24 00:55:57', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', NULL, NULL, '2026-11-24 00:56:57', 'Đã thanh toán', NULL, NULL),
(140, 'NV20261205-2386', 6, 30, 5, 2, 2, 250000, 150000, 740000, '2026-11-24 10:43:23', NULL, '2026-12-05 08:20:00', NULL, '2026-11-24 10:51:23', 'Đã thanh toán', NULL, NULL),
(141, 'NV20261212-3209', 8, 36, NULL, 4, 0, 450000, 250000, 1800000, '2026-11-24 10:43:50', NULL, NULL, NULL, '2026-11-24 10:50:50', 'Đã thanh toán', NULL, NULL),
(142, 'NV20261210-1927', 12, 34, 5, 1, 0, 480000, 300000, 420000, '2026-11-24 12:21:40', NULL, NULL, NULL, '2026-11-24 12:24:40', 'Đã thanh toán', NULL, NULL),
(143, 'NV20261225-9365', 13, 52, NULL, 1, 0, 480000, 300000, 480000, '2026-11-25 01:28:22', NULL, NULL, NULL, '2026-11-25 01:29:22', 'Đã thanh toán', NULL, NULL),
(144, 'NV20261230-4639', 3, 63, 2, 4, 0, 350000, 200000, 1260000, '2026-11-25 01:35:38', NULL, NULL, NULL, '2026-11-25 01:37:38', 'Đã thanh toán', NULL, NULL),
(145, 'NV20261213-4749', 1, 37, NULL, 1, 0, 480000, 300000, 480000, '2026-11-25 02:16:13', NULL, NULL, NULL, '2026-11-25 02:21:13', 'Đã thanh toán', NULL, NULL),
(146, 'NV20261225-5002', 2, 51, 5, 1, 2, 220000, 130000, 420000, '2026-11-25 02:22:05', NULL, NULL, 'Thời tiết xấu, muốn đổi sang dịp khác.', '2026-11-25 02:28:05', 'Đã hoàn tiền', NULL, NULL),
(147, 'NV20261213-6852', 7, 37, 5, 2, 0, 480000, 300000, 900000, '2026-11-25 02:35:36', NULL, NULL, NULL, '2026-11-25 02:38:36', 'Đã thanh toán', NULL, NULL),
(148, 'NV20270105-0062', 12, 73, 5, 2, 0, 280000, 150000, 500000, '2026-11-25 06:38:22', NULL, NULL, NULL, '2026-11-25 06:45:22', 'Đã thanh toán', NULL, NULL),
(149, 'NV20261227-5035', 13, 58, 5, 4, 1, 450000, 250000, 1990000, '2026-11-25 09:29:03', NULL, NULL, NULL, '2026-11-25 09:31:03', 'Đã thanh toán', NULL, NULL),
(150, 'NV20261215-5892', 10, 41, 5, 2, 1, 280000, 150000, 650000, '2026-11-25 21:01:52', 'Một người ăn chay.', NULL, NULL, '2026-11-25 21:08:52', 'Đã thanh toán', NULL, NULL),
(151, 'NV20261210-1026', 9, 35, NULL, 4, 1, 300000, 180000, 1380000, '2026-11-26 01:11:10', NULL, NULL, NULL, '2026-11-26 01:17:10', 'Đã thanh toán', NULL, NULL),
(152, 'NV20270103-8661', 11, 72, 5, 1, 2, 200000, 120000, 380000, '2026-11-26 02:36:32', NULL, NULL, NULL, '2026-11-26 02:37:32', 'Đã thanh toán', NULL, NULL),
(153, 'NV20270105-6982', 12, 74, NULL, 2, 0, 250000, 150000, 500000, '2026-11-26 07:34:11', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', NULL, NULL, '2026-11-26 07:42:11', 'Đã thanh toán', NULL, NULL),
(154, 'NV20261226-5338', 12, 54, 5, 2, 1, 300000, 180000, 720000, '2026-11-26 08:04:26', NULL, NULL, NULL, '2026-11-26 08:06:26', 'Đã thanh toán', NULL, NULL),
(155, 'NV20261226-9232', 9, 55, 5, 2, 0, 250000, 150000, 440000, '2026-11-26 08:47:14', NULL, NULL, NULL, '2026-11-26 08:55:14', 'Đã thanh toán', NULL, NULL),
(156, 'NV20270103-8539', 9, 70, NULL, 2, 1, 250000, 150000, 650000, '2026-11-26 15:49:42', NULL, NULL, NULL, '2026-11-26 15:51:42', 'Đã thanh toán', NULL, NULL),
(157, 'NV20270110-7804', 10, 78, 5, 2, 0, 450000, 250000, 840000, '2026-11-26 16:57:42', NULL, NULL, NULL, '2026-11-26 17:01:42', 'Đã thanh toán', NULL, NULL),
(158, 'NV20270103-8158', 12, 71, NULL, 2, 1, 250000, 150000, 650000, '2026-11-26 18:12:03', NULL, NULL, NULL, '2026-11-26 18:20:03', 'Đã thanh toán', NULL, NULL),
(159, 'NV20261227-8663', 7, 60, NULL, 3, 0, 250000, 150000, 750000, '2026-11-26 18:50:02', NULL, NULL, NULL, '2026-11-26 18:51:02', 'Đã thanh toán', NULL, NULL),
(160, 'NV20261219-9593', 9, 43, NULL, 3, 2, 200000, 120000, 840000, '2026-11-26 20:38:43', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-11-26 20:46:43', 'Đã thanh toán', NULL, NULL),
(161, 'NV20261215-3116', 6, 40, NULL, 3, 0, 350000, 200000, 1050000, '2026-11-26 22:07:32', 'Một người ăn chay.', NULL, NULL, '2026-11-26 22:08:32', 'Đã thanh toán', NULL, NULL),
(162, 'NV20261128-3479', 2, 27, NULL, 1, 0, 480000, 300000, 480000, '2026-11-27 03:54:30', NULL, '2026-11-28 08:26:00', NULL, '2026-11-27 04:02:30', 'Đã thanh toán', NULL, NULL),
(163, 'NV20270102-6351', 1, 65, NULL, 4, 0, 250000, 150000, 1000000, '2026-11-27 07:52:18', NULL, NULL, NULL, '2026-11-27 07:59:18', 'Đã thanh toán', NULL, NULL),
(164, 'NV20261226-7697', 11, 55, 5, 4, 1, 250000, 150000, 1090000, '2026-11-27 08:32:57', NULL, NULL, 'Quá thời hạn thanh toán 10 phút, hệ thống tự động hủy.', NULL, 'Đã hủy không hoàn tiền', NULL, NULL),
(165, 'NV20270102-2232', 1, 66, NULL, 1, 0, 280000, 150000, 280000, '2026-11-28 01:00:24', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-11-28 01:02:24', 'Đã thanh toán', NULL, NULL),
(166, 'NV20270102-9702', 5, 69, 5, 1, 2, 320000, 180000, 620000, '2026-11-28 01:33:02', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-11-28 01:38:02', 'Đã thanh toán', NULL, NULL),
(167, 'NV20270103-8403', 3, 71, 5, 1, 2, 250000, 150000, 490000, '2026-11-28 07:40:31', NULL, NULL, NULL, '2026-11-28 07:47:31', 'Đã thanh toán', NULL, NULL),
(168, 'NV20261230-4926', 14, 62, 5, 3, 1, 280000, 150000, 930000, '2026-11-28 08:31:21', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-11-28 08:38:21', 'Đã thanh toán', NULL, NULL),
(169, 'NV20270102-0276', 3, 66, 2, 4, 1, 280000, 150000, 1143000, '2026-11-28 10:24:55', NULL, NULL, NULL, '2026-11-28 10:27:55', 'Đã thanh toán', NULL, NULL),
(170, 'NV20261227-3826', 14, 60, 5, 2, 1, 250000, 150000, 590000, '2026-11-28 15:54:10', 'Một người ăn chay.', NULL, NULL, '2026-11-28 15:55:10', 'Đã thanh toán', NULL, NULL),
(171, 'NV20270102-9887', 6, 69, 2, 4, 0, 320000, 180000, 1152000, '2026-11-29 00:38:11', NULL, NULL, NULL, '2026-11-29 00:40:11', 'Đã thanh toán', NULL, NULL),
(172, 'NV20261215-9485', 8, 40, NULL, 4, 0, 350000, 200000, 1400000, '2026-11-29 01:47:36', NULL, NULL, NULL, '2026-11-29 01:50:36', 'Đã thanh toán', NULL, NULL),
(173, 'NV20261219-3369', 10, 43, 5, 4, 0, 200000, 120000, 740000, '2026-11-29 12:28:50', NULL, NULL, NULL, '2026-11-29 12:30:50', 'Đã thanh toán', NULL, NULL),
(174, 'NV20261213-2669', 6, 39, NULL, 1, 1, 300000, 180000, 480000, '2026-11-29 13:15:01', NULL, NULL, NULL, '2026-11-29 13:19:01', 'Đã thanh toán', NULL, NULL),
(175, 'NV20270102-5654', 6, 68, NULL, 4, 1, 250000, 150000, 1150000, '2026-11-29 15:57:28', NULL, NULL, NULL, '2026-11-29 16:00:28', 'Đã thanh toán', NULL, NULL),
(176, 'NV20261227-5135', 11, 57, NULL, 1, 1, 350000, 200000, 550000, '2026-11-29 17:22:12', NULL, NULL, NULL, '2026-11-29 17:25:12', 'Đã thanh toán', NULL, NULL),
(177, 'NV20261220-6336', 6, 47, NULL, 2, 2, 350000, 200000, 1100000, '2026-11-29 18:16:07', NULL, NULL, 'Đơn vị hủy ca: nghệ nhân bận tham gia triển lãm gốm, Nét Việt hoàn 100% tiền vé.', '2026-11-29 18:21:07', 'Đã hoàn tiền', NULL, NULL),
(178, 'NV20261227-3508', 7, 59, NULL, 3, 2, 200000, 120000, 840000, '2026-11-29 18:59:36', NULL, NULL, NULL, '2026-11-29 19:03:36', 'Đã thanh toán', NULL, NULL),
(179, 'NV20261227-2176', 12, 57, 5, 1, 1, 350000, 200000, 490000, '2026-11-29 23:22:05', NULL, NULL, NULL, '2026-11-29 23:27:05', 'Đã thanh toán', NULL, NULL),
(180, 'NV20261220-8147', 11, 47, NULL, 3, 2, 350000, 200000, 1450000, '2026-11-29 23:25:51', NULL, NULL, 'Đơn vị hủy ca: nghệ nhân bận tham gia triển lãm gốm, Nét Việt hoàn 100% tiền vé.', '2026-11-29 23:31:51', 'Đã hoàn tiền', NULL, NULL),
(181, 'NV20270105-6864', 14, 73, 5, 3, 2, 280000, 150000, 1080000, '2026-11-30 01:23:04', NULL, NULL, NULL, '2026-11-30 01:29:04', 'Đã thanh toán', NULL, NULL),
(182, 'NV20270103-9628', 11, 70, 5, 3, 0, 250000, 150000, 690000, '2026-11-30 09:13:31', NULL, NULL, NULL, '2026-11-30 09:19:31', 'Đã thanh toán', NULL, NULL),
(183, 'NV20261210-9717', 13, 35, NULL, 1, 0, 300000, 180000, 300000, '2026-11-30 10:44:46', NULL, NULL, NULL, '2026-11-30 10:51:46', 'Đã thanh toán', NULL, NULL),
(184, 'NV20261219-2958', 11, 44, 2, 4, 0, 480000, 300000, 1770000, '2026-11-30 15:32:24', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', NULL, 'Trùng lịch công tác.', '2026-11-30 15:37:24', 'Chờ hoàn tiền', NULL, NULL),
(185, 'NV20261225-1902', 11, 50, 5, 2, 0, 200000, 120000, 340000, '2026-11-30 16:18:28', NULL, NULL, NULL, '2026-11-30 16:26:28', 'Đã thanh toán', NULL, NULL),
(186, 'NV20261205-6929', 1, 31, NULL, 3, 0, 480000, 300000, 1440000, '2026-12-01 02:48:46', NULL, '2026-12-05 13:45:00', NULL, '2026-12-01 02:50:46', 'Đã thanh toán', NULL, NULL),
(187, 'NV20261225-3932', 11, 52, 1, 3, 0, 480000, 300000, 1340000, '2026-12-01 06:20:38', NULL, NULL, NULL, '2026-12-01 06:23:38', 'Đã thanh toán', NULL, NULL),
(188, 'NV20261205-0103', 10, 30, NULL, 4, 0, 250000, 150000, 1000000, '2026-12-01 07:11:58', NULL, NULL, NULL, '2026-12-01 07:13:58', 'Đã thanh toán', NULL, NULL),
(189, 'NV20261213-8220', 3, 39, NULL, 2, 1, 300000, 180000, 780000, '2026-12-01 08:22:15', NULL, NULL, NULL, '2026-12-01 08:28:15', 'Đã thanh toán', NULL, NULL),
(190, 'NV20261225-1610', 8, 51, 1, 3, 0, 220000, 130000, 561000, '2026-12-01 08:43:23', NULL, NULL, NULL, '2026-12-01 08:49:23', 'Đã thanh toán', NULL, NULL),
(191, 'NV20261206-0031', 7, 33, 1, 3, 2, 320000, 180000, 1220000, '2026-12-01 10:23:54', NULL, '2026-12-06 13:48:00', NULL, '2026-12-01 10:27:54', 'Đã thanh toán', NULL, NULL),
(192, 'NV20261226-7644', 8, 56, 2, 4, 2, 320000, 180000, 1490000, '2026-12-01 13:14:18', NULL, NULL, NULL, '2026-12-01 13:22:18', 'Đã thanh toán', NULL, NULL),
(193, 'NV20270110-8940', 9, 78, NULL, 3, 1, 450000, 250000, 1600000, '2026-12-01 18:20:01', NULL, NULL, NULL, '2026-12-01 18:22:01', 'Đã thanh toán', NULL, NULL),
(194, 'NV20261219-0930', 2, 43, 1, 2, 1, 200000, 120000, 442000, '2026-12-01 18:37:13', NULL, NULL, NULL, '2026-12-01 18:44:13', 'Đã thanh toán', NULL, NULL),
(195, 'NV20270103-0187', 7, 70, NULL, 1, 0, 250000, 150000, 250000, '2026-12-01 19:28:58', NULL, NULL, NULL, '2026-12-01 19:34:58', 'Đã thanh toán', NULL, NULL),
(196, 'NV20261230-3931', 6, 62, 1, 4, 0, 280000, 150000, 1020000, '2026-12-01 20:37:33', NULL, NULL, NULL, '2026-12-01 20:41:33', 'Đã thanh toán', NULL, NULL),
(197, 'NV20261220-8077', 7, 46, NULL, 3, 2, 200000, 120000, 840000, '2026-12-01 21:19:17', NULL, NULL, 'Quá thời hạn thanh toán 10 phút, hệ thống tự động hủy.', NULL, 'Đã hủy không hoàn tiền', NULL, NULL),
(198, 'NV20261226-5993', 8, 55, 1, 2, 1, 250000, 150000, 552500, '2026-12-01 21:53:28', NULL, NULL, NULL, '2026-12-01 22:01:28', 'Đã thanh toán', NULL, NULL),
(199, 'NV20270103-6943', 7, 72, 1, 3, 1, 200000, 120000, 620000, '2026-12-01 22:54:48', NULL, NULL, NULL, '2026-12-01 22:58:48', 'Đã thanh toán', NULL, NULL),
(200, 'NV20261225-0383', 11, 51, NULL, 1, 0, 220000, 130000, 220000, '2026-12-02 02:13:33', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-12-02 02:17:33', 'Đã thanh toán', NULL, NULL),
(201, 'NV20261205-7335', 2, 29, 1, 4, 2, 350000, 200000, 1700000, '2026-12-02 02:50:22', NULL, NULL, NULL, '2026-12-02 02:55:22', 'Đã thanh toán', NULL, NULL),
(202, 'NV20261215-2109', 12, 42, NULL, 2, 1, 300000, 180000, 780000, '2026-12-02 08:45:26', 'Một người ăn chay.', NULL, 'Quá thời hạn thanh toán 10 phút, hệ thống tự động hủy.', NULL, 'Đã hủy không hoàn tiền', NULL, NULL),
(203, 'NV20261230-9090', 7, 63, 1, 1, 1, 350000, 200000, 467500, '2026-12-02 08:53:29', NULL, NULL, NULL, '2026-12-02 08:59:29', 'Đã thanh toán', NULL, NULL),
(204, 'NV20270102-7920', 13, 69, 2, 3, 1, 320000, 180000, 1026000, '2026-12-02 11:22:41', NULL, NULL, NULL, '2026-12-02 11:28:41', 'Đã thanh toán', NULL, NULL),
(205, 'NV20261220-3140', 1, 46, NULL, 4, 0, 200000, 120000, 800000, '2026-12-02 11:36:42', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-12-02 11:39:42', 'Đã thanh toán', NULL, NULL),
(206, 'NV20261230-5573', 9, 62, NULL, 2, 1, 280000, 150000, 710000, '2026-12-02 15:42:52', NULL, NULL, NULL, '2026-12-02 15:50:52', 'Đã thanh toán', NULL, NULL),
(207, 'NV20261226-4401', 9, 56, NULL, 4, 0, 320000, 180000, 1280000, '2026-12-02 18:51:20', NULL, NULL, NULL, '2026-12-02 18:56:20', 'Đã thanh toán', NULL, NULL),
(208, 'NV20261206-5328', 11, 32, 1, 4, 1, 280000, 150000, 1170000, '2026-12-02 20:06:42', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', '2026-12-06 13:43:00', NULL, '2026-12-02 20:09:42', 'Đã thanh toán', NULL, NULL),
(209, 'NV20261225-1749', 6, 49, 1, 2, 1, 320000, 180000, 720000, '2026-12-02 22:45:42', NULL, NULL, NULL, '2026-12-02 22:51:42', 'Đã thanh toán', NULL, NULL),
(210, 'NV20261227-0025', 9, 57, 1, 4, 1, 350000, 200000, 1500000, '2026-12-03 04:05:08', NULL, NULL, NULL, '2026-12-03 04:11:08', 'Đã thanh toán', NULL, NULL),
(211, 'NV20261220-1709', 10, 45, 1, 2, 0, 250000, 150000, 425000, '2026-12-03 04:09:22', NULL, NULL, NULL, '2026-12-03 04:16:22', 'Đã thanh toán', NULL, NULL),
(212, 'NV20261219-0273', 10, 44, 2, 4, 0, 480000, 300000, 1770000, '2026-12-03 07:07:57', NULL, NULL, NULL, '2026-12-03 07:09:57', 'Đã thanh toán', NULL, NULL),
(213, 'NV20261205-6009', 1, 30, NULL, 2, 2, 250000, 150000, 800000, '2026-12-03 09:02:56', NULL, '2026-12-05 08:27:00', NULL, '2026-12-03 09:03:56', 'Đã thanh toán', NULL, NULL),
(214, 'NV20270102-5800', 14, 69, 1, 2, 1, 320000, 180000, 720000, '2026-12-03 12:00:23', NULL, NULL, NULL, '2026-12-03 12:01:23', 'Đã thanh toán', NULL, NULL),
(215, 'NV20270105-9727', 2, 73, NULL, 2, 1, 280000, 150000, 710000, '2026-12-03 12:45:32', NULL, NULL, NULL, '2026-12-03 12:48:32', 'Đã thanh toán', NULL, NULL),
(216, 'NV20270105-1773', 13, 74, NULL, 2, 2, 250000, 150000, 800000, '2026-12-03 16:30:11', NULL, NULL, NULL, '2026-12-03 16:31:11', 'Đã thanh toán', NULL, NULL),
(217, 'NV20261226-9132', 6, 54, NULL, 3, 0, 300000, 180000, 900000, '2026-12-03 21:33:29', NULL, NULL, NULL, '2026-12-03 21:40:29', 'Đã thanh toán', NULL, NULL),
(218, 'NV20261215-5226', 3, 40, NULL, 3, 1, 350000, 200000, 1250000, '2026-12-03 23:47:25', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-12-03 23:51:25', 'Đã thanh toán', NULL, NULL),
(219, 'NV20261215-0485', 11, 40, NULL, 3, 1, 350000, 200000, 1250000, '2026-12-04 05:34:25', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-12-04 05:36:25', 'Đã thanh toán', NULL, NULL),
(220, 'NV20270105-9615', 5, 74, 1, 3, 0, 250000, 150000, 650000, '2026-12-04 09:19:15', NULL, NULL, NULL, '2026-12-04 09:23:15', 'Đã thanh toán', NULL, NULL),
(221, 'NV20261225-6871', 2, 49, NULL, 3, 2, 320000, 180000, 1320000, '2026-12-04 20:13:57', NULL, NULL, NULL, '2026-12-04 20:16:57', 'Đã thanh toán', NULL, NULL),
(222, 'NV20261227-2647', 14, 61, NULL, 2, 2, 250000, 150000, 800000, '2026-12-04 22:27:49', NULL, NULL, NULL, '2026-12-04 22:32:49', 'Đã thanh toán', NULL, NULL),
(223, 'NV20261213-4473', 6, 37, NULL, 2, 0, 480000, 300000, 960000, '2026-12-05 02:31:15', NULL, NULL, NULL, '2026-12-05 02:39:15', 'Đã thanh toán', NULL, NULL),
(224, 'NV20270102-8129', 3, 68, 1, 4, 0, 250000, 150000, 900000, '2026-12-05 03:42:00', NULL, NULL, NULL, '2026-12-05 03:50:00', 'Đã thanh toán', NULL, NULL),
(225, 'NV20270105-8939', 5, 73, NULL, 4, 0, 280000, 150000, 1120000, '2026-12-05 04:20:19', NULL, NULL, NULL, '2026-12-05 04:23:19', 'Đã thanh toán', NULL, NULL),
(226, 'NV20270102-9957', 8, 69, 1, 4, 0, 320000, 180000, 1180000, '2026-12-05 05:51:21', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', NULL, NULL, '2026-12-05 05:55:21', 'Đã thanh toán', NULL, NULL),
(227, 'NV20270103-1233', 1, 70, NULL, 1, 0, 250000, 150000, 250000, '2026-12-05 12:11:58', NULL, NULL, NULL, '2026-12-05 12:19:58', 'Đã thanh toán', NULL, NULL),
(228, 'NV20261227-8716', 2, 59, 1, 3, 2, 200000, 120000, 740000, '2026-12-05 13:23:22', NULL, NULL, NULL, '2026-12-05 13:25:22', 'Đã thanh toán', NULL, NULL),
(229, 'NV20270109-0467', 9, 75, 2, 3, 2, 350000, 200000, 1305000, '2026-12-05 15:12:55', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-12-05 15:18:55', 'Đã thanh toán', NULL, NULL),
(230, 'NV20261230-8771', 5, 64, 1, 4, 2, 300000, 180000, 1460000, '2026-12-05 15:13:16', NULL, NULL, NULL, '2026-12-05 15:14:16', 'Đã thanh toán', NULL, NULL),
(231, 'NV20261220-6680', 7, 45, NULL, 3, 1, 250000, 150000, 900000, '2026-12-05 17:03:17', NULL, NULL, NULL, '2026-12-05 17:10:17', 'Đã thanh toán', NULL, NULL),
(232, 'NV20270109-2603', 3, 76, NULL, 1, 2, 250000, 150000, 550000, '2026-12-05 17:43:32', NULL, NULL, NULL, '2026-12-05 17:51:32', 'Đã thanh toán', NULL, NULL),
(233, 'NV20261212-2701', 11, 36, 2, 2, 1, 450000, 250000, 1035000, '2026-12-05 18:01:03', NULL, NULL, NULL, '2026-12-05 18:02:03', 'Đã thanh toán', NULL, NULL),
(234, 'NV20261225-5190', 12, 51, NULL, 3, 1, 220000, 130000, 790000, '2026-12-05 21:48:23', NULL, NULL, NULL, '2026-12-05 21:56:23', 'Đã thanh toán', NULL, NULL),
(235, 'NV20261225-6433', 1, 52, NULL, 4, 0, 480000, 300000, 1920000, '2026-12-06 00:23:45', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-12-06 00:27:45', 'Đã thanh toán', NULL, NULL),
(236, 'NV20261226-3513', 1, 56, NULL, 4, 2, 320000, 180000, 1640000, '2026-12-06 00:45:05', 'Một người ăn chay.', NULL, NULL, '2026-12-06 00:49:05', 'Đã thanh toán', NULL, NULL),
(237, 'NV20270105-9913', 10, 74, NULL, 2, 0, 250000, 150000, 500000, '2026-12-06 02:29:41', NULL, NULL, NULL, '2026-12-06 02:33:41', 'Đã thanh toán', NULL, NULL),
(238, 'NV20261215-5088', 8, 41, 1, 3, 0, 280000, 150000, 740000, '2026-12-06 03:35:00', NULL, NULL, 'Gia đình có việc đột xuất.', '2026-12-06 03:36:00', 'Chờ hoàn tiền', NULL, NULL),
(239, 'NV20261219-2542', 8, 43, 1, 4, 2, 200000, 120000, 940000, '2026-12-06 04:14:01', NULL, NULL, NULL, '2026-12-06 04:15:01', 'Đã thanh toán', NULL, NULL),
(240, 'NV20270109-9531', 12, 75, NULL, 1, 2, 350000, 200000, 750000, '2026-12-06 04:16:41', NULL, NULL, NULL, '2026-12-06 04:20:41', 'Đã thanh toán', NULL, NULL),
(241, 'NV20261220-4072', 5, 45, NULL, 1, 1, 250000, 150000, 400000, '2026-12-06 09:14:24', 'Một người ăn chay.', NULL, NULL, '2026-12-06 09:22:24', 'Đã thanh toán', NULL, NULL),
(242, 'NV20270102-7073', 2, 67, 1, 3, 1, 300000, 180000, 980000, '2026-12-06 10:33:30', NULL, NULL, NULL, '2026-12-06 10:41:30', 'Đã thanh toán', NULL, NULL),
(243, 'NV20261225-6387', 6, 50, 1, 3, 1, 200000, 120000, 620000, '2026-12-06 14:53:33', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-12-06 14:57:33', 'Đã thanh toán', NULL, NULL),
(244, 'NV20261225-9700', 6, 51, NULL, 1, 1, 220000, 130000, 350000, '2026-12-06 22:14:36', 'Nhóm bạn đi cùng, muốn ngồi gần nhau.', NULL, 'Quá thời hạn thanh toán 10 phút, hệ thống tự động hủy.', NULL, 'Đã hủy không hoàn tiền', NULL, NULL),
(245, 'NV20261227-3931', 14, 58, 1, 2, 1, 450000, 250000, 1050000, '2026-12-07 05:06:12', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, NULL, '2026-12-07 05:12:12', 'Đã thanh toán', NULL, NULL),
(246, 'NV20261226-4851', 13, 53, 1, 3, 2, 280000, 150000, 1040000, '2026-12-07 05:52:22', 'Cần xuất hóa đơn công ty.', NULL, NULL, '2026-12-07 05:57:22', 'Đã thanh toán', NULL, NULL),
(247, 'NV20261225-0527', 13, 49, NULL, 4, 2, 320000, 180000, 1640000, '2026-12-07 06:47:45', NULL, NULL, NULL, '2026-12-07 06:48:45', 'Đã thanh toán', NULL, NULL),
(248, 'NV20261210-8439', 1, 34, 2, 3, 0, 480000, 300000, 1296000, '2026-12-07 07:28:02', NULL, NULL, NULL, '2026-12-07 07:29:02', 'Đã thanh toán', NULL, NULL),
(249, 'NV20261227-5407', 2, 57, NULL, 4, 1, 350000, 200000, 1600000, '2026-12-07 12:06:53', NULL, NULL, NULL, '2026-12-07 12:14:53', 'Đã thanh toán', NULL, NULL),
(250, 'NV20270109-5681', 3, 77, 1, 1, 1, 200000, 120000, 272000, '2026-12-07 18:03:23', NULL, NULL, NULL, '2026-12-07 18:08:23', 'Đã thanh toán', NULL, NULL),
(251, 'NV20261220-5079', 3, 47, NULL, 2, 2, 350000, 200000, 1100000, '2026-12-07 19:03:35', 'Gia đình có trẻ nhỏ, mong được hỗ trợ thêm.', NULL, 'Đơn vị hủy ca: nghệ nhân bận tham gia triển lãm gốm, Nét Việt hoàn 100% tiền vé.', '2026-12-07 19:07:35', 'Chờ hoàn tiền', NULL, NULL),
(252, 'NV20270109-8298', 8, 77, 1, 2, 2, 200000, 120000, 544000, '2026-12-07 19:05:51', NULL, NULL, NULL, '2026-12-07 19:06:51', 'Đã thanh toán', NULL, NULL),
(253, 'NV20270110-9125', 14, 78, 1, 4, 2, 450000, 250000, 2200000, '2026-12-07 19:24:02', NULL, NULL, NULL, '2026-12-07 19:29:02', 'Đã thanh toán', NULL, NULL),
(254, 'NV20270102-5560', 5, 66, NULL, 2, 2, 280000, 150000, 860000, '2026-12-07 19:46:54', NULL, NULL, NULL, '2026-12-07 19:52:54', 'Đã thanh toán', NULL, NULL),
(255, 'NV20261215-5398', 1, 40, NULL, 3, 1, 350000, 200000, 1250000, '2026-12-07 21:45:26', NULL, NULL, NULL, '2026-12-07 21:51:26', 'Đã thanh toán', NULL, NULL),
(256, 'NV20261220-3559', 10, 47, 2, 4, 0, 350000, 200000, 1260000, '2026-12-07 22:53:43', NULL, NULL, 'Đơn vị hủy ca: nghệ nhân bận tham gia triển lãm gốm, Nét Việt hoàn 100% tiền vé.', '2026-12-07 22:55:43', 'Chờ hoàn tiền', NULL, NULL),
(257, 'NV20261219-0229', 1, 43, NULL, 1, 0, 200000, 120000, 200000, '2026-12-08 03:33:43', NULL, NULL, NULL, '2026-12-08 03:39:43', 'Đã thanh toán', NULL, NULL),
(258, 'NV20261225-2701', 10, 50, 1, 2, 1, 200000, 120000, 442000, '2026-12-08 04:57:09', NULL, NULL, NULL, '2026-12-08 05:00:09', 'Đã thanh toán', NULL, NULL),
(259, 'NV20261215-1530', 1, 41, 1, 3, 2, 280000, 150000, 1040000, '2026-12-08 09:56:42', NULL, NULL, NULL, NULL, 'Chờ thanh toán', NULL, NULL);

-- gd_hoan_tien: 6 dòng
INSERT INTO gd_hoan_tien (MaHT, MaDon, MaNV, SoTienHoan, MaGDHoan, AnhGDHoan, TGHoanTien) VALUES
(1, 8, 7, 900000, 'FT263447882892', 'hoan-tien/FT263447882892.jpg', '2026-10-10 11:54:27'),
(2, 22, 7, 920000, 'FT263423553116', 'hoan-tien/FT263423553116.jpg', '2026-10-21 04:44:38'),
(3, 51, 4, 720000, 'FT263449352995', 'hoan-tien/FT263449352995.jpg', '2026-11-01 23:19:03'),
(4, 146, 4, 420000, 'FT263433972296', 'hoan-tien/FT263433972296.jpg', '2026-11-30 05:45:05'),
(5, 177, 5, 1100000, 'FT263463066153', 'hoan-tien/FT263463066153.jpg', '2026-12-07 11:15:00'),
(6, 180, 7, 1450000, 'FT263473194861', 'hoan-tien/FT263473194861.jpg', '2026-12-07 12:59:00');

-- danh_gia: 46 dòng
INSERT INTO danh_gia (MaDG, MaKH, MaTN, MaNV, SoSao, NoiDung, TGDanhGia, NoiDungPH, TGPhanHoi, TrangThai) VALUES
(1, 2, 1, 6, 4, NULL, '2026-10-18 15:49:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-10-19 15:33:00', 'Hiển thị'),
(2, 8, 5, NULL, 1, 'Quá tệ, lừa đảo, đừng ai đặt!!!', '2026-10-18 18:30:00', NULL, NULL, 'Ẩn'),
(3, 2, 6, 6, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-10-20 05:28:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-10-20 07:46:00', 'Hiển thị'),
(4, 6, 8, 5, 2, NULL, '2026-10-20 18:04:00', 'Cảm ơn góp ý của anh/chị. Nét Việt sẽ điều chỉnh số khách mỗi ca để nghệ nhân hỗ trợ tốt hơn ạ.', '2026-10-21 08:21:00', 'Hiển thị'),
(5, 14, 8, 4, 5, 'Tuyệt vời! Nghệ nhân hướng dẫn rất tận tình, cả nhà đều thích.', '2026-10-20 22:40:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-10-21 13:44:00', 'Hiển thị'),
(6, 13, 5, NULL, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-10-21 02:13:00', NULL, NULL, 'Hiển thị'),
(7, 8, 8, 6, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-10-21 02:43:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-10-21 12:20:00', 'Hiển thị'),
(8, 13, 8, 7, 4, 'Nghệ nhân nhiệt tình, nhưng thời gian hơi ngắn so với mong đợi.', '2026-10-21 07:38:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-10-21 14:51:00', 'Hiển thị'),
(9, 1, 8, 5, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-10-25 14:38:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-10-26 02:30:00', 'Hiển thị'),
(10, 1, 5, NULL, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-10-26 13:36:00', NULL, NULL, 'Hiển thị'),
(11, 12, 8, NULL, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-10-26 20:41:00', NULL, NULL, 'Hiển thị'),
(12, 3, 9, 5, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-10-26 23:58:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-10-27 17:29:00', 'Hiển thị'),
(13, 14, 9, NULL, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-10-27 03:49:00', NULL, NULL, 'Hiển thị'),
(14, 11, 8, NULL, 4, 'Hoạt động hay, chỉ hơi đông vào cuối tuần.', '2026-10-27 06:28:00', NULL, NULL, 'Hiển thị'),
(15, 3, 8, NULL, 5, NULL, '2026-10-27 06:32:00', NULL, NULL, 'Hiển thị'),
(16, 8, 2, NULL, 4, 'Trải nghiệm tốt, chỗ gửi xe hơi xa.', '2026-10-31 21:35:00', NULL, NULL, 'Hiển thị'),
(17, 12, 2, NULL, 5, 'Tuyệt vời! Nghệ nhân hướng dẫn rất tận tình, cả nhà đều thích.', '2026-11-01 13:41:00', NULL, NULL, 'Hiển thị'),
(18, 12, 5, NULL, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-11-03 00:46:00', NULL, NULL, 'Hiển thị'),
(19, 6, 5, NULL, 4, 'Trải nghiệm tốt, chỗ gửi xe hơi xa.', '2026-11-03 03:04:00', NULL, NULL, 'Hiển thị'),
(20, 2, 5, 7, 4, 'Nghệ nhân nhiệt tình, nhưng thời gian hơi ngắn so với mong đợi.', '2026-11-03 10:27:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-11-04 10:17:00', 'Hiển thị'),
(21, 6, 2, NULL, 5, NULL, '2026-11-07 22:08:00', NULL, NULL, 'Hiển thị'),
(22, 14, 10, NULL, 2, 'Ca quá đông, nghệ nhân không hướng dẫn kịp từng người.', '2026-11-09 00:45:00', NULL, NULL, 'Hiển thị'),
(23, 13, 10, 5, 4, 'Trải nghiệm tốt, chỗ gửi xe hơi xa.', '2026-11-09 02:49:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-11-09 09:41:00', 'Hiển thị'),
(24, 11, 10, NULL, 5, NULL, '2026-11-10 04:43:00', NULL, NULL, 'Hiển thị'),
(25, 7, 10, 4, 5, 'Con mình rất hào hứng, sản phẩm mang về đẹp hơn mong đợi.', '2026-11-10 11:42:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-11-10 13:58:00', 'Hiển thị'),
(26, 2, 9, 5, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-11-11 03:14:00', 'Cảm ơn anh/chị đã tin chọn Nét Việt! Hẹn gặp lại ở các trải nghiệm tiếp theo ạ.', '2026-11-11 21:20:00', 'Hiển thị'),
(27, 7, 4, NULL, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-11-11 12:35:00', NULL, NULL, 'Hiển thị'),
(28, 14, 1, 4, 5, 'Tuyệt vời! Nghệ nhân hướng dẫn rất tận tình, cả nhà đều thích.', '2026-11-15 20:55:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-11-16 17:56:00', 'Hiển thị'),
(29, 1, 4, 6, 3, NULL, '2026-11-15 21:33:00', 'Cảm ơn góp ý của anh/chị. Nét Việt sẽ điều chỉnh số khách mỗi ca để nghệ nhân hỗ trợ tốt hơn ạ.', '2026-11-16 17:33:00', 'Hiển thị'),
(30, 9, 4, 6, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-11-16 21:55:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-11-17 18:25:00', 'Hiển thị'),
(31, 7, 8, NULL, 3, NULL, '2026-11-16 22:28:00', NULL, NULL, 'Hiển thị'),
(32, 3, 1, NULL, 4, 'Trải nghiệm tốt, chỗ gửi xe hơi xa.', '2026-11-18 00:34:00', NULL, NULL, 'Hiển thị'),
(33, 10, 1, NULL, 2, 'Ca quá đông, nghệ nhân không hướng dẫn kịp từng người.', '2026-11-18 13:18:00', NULL, NULL, 'Hiển thị'),
(34, 9, 1, 4, 2, 'Ca quá đông, nghệ nhân không hướng dẫn kịp từng người.', '2026-11-23 09:33:00', 'Cảm ơn góp ý của anh/chị. Nét Việt sẽ điều chỉnh số khách mỗi ca để nghệ nhân hỗ trợ tốt hơn ạ.', '2026-11-24 05:20:00', 'Hiển thị'),
(35, 14, 7, NULL, 2, NULL, '2026-11-23 11:37:00', NULL, NULL, 'Hiển thị'),
(36, 1, 1, NULL, 4, 'Nghệ nhân nhiệt tình, nhưng thời gian hơi ngắn so với mong đợi.', '2026-11-23 15:33:00', NULL, NULL, 'Hiển thị'),
(37, 5, 1, 5, 5, 'Tuyệt vời! Nghệ nhân hướng dẫn rất tận tình, cả nhà đều thích.', '2026-11-24 00:46:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-11-24 03:24:00', 'Hiển thị'),
(38, 5, 4, 7, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-11-24 06:58:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-11-25 02:34:00', 'Hiển thị'),
(39, 3, 10, 4, 2, 'Ca quá đông, nghệ nhân không hướng dẫn kịp từng người.', '2026-11-29 09:01:00', 'Cảm ơn góp ý của anh/chị. Nét Việt sẽ điều chỉnh số khách mỗi ca để nghệ nhân hỗ trợ tốt hơn ạ.', '2026-11-29 21:55:00', 'Hiển thị'),
(40, 12, 3, NULL, 4, 'Nghệ nhân nhiệt tình, nhưng thời gian hơi ngắn so với mong đợi.', '2026-11-29 22:11:00', NULL, NULL, 'Hiển thị'),
(41, 2, 10, 7, 5, 'Đặt vé nhanh, check-in bằng QR rất tiện. Rất hài lòng!', '2026-11-30 11:06:00', 'Nét Việt rất vui vì anh/chị có buổi trải nghiệm đáng nhớ. Cảm ơn những chia sẻ quý giá!', '2026-11-30 14:31:00', 'Hiển thị'),
(42, 1, 6, NULL, 5, 'Con mình rất hào hứng, sản phẩm mang về đẹp hơn mong đợi.', '2026-12-06 00:02:00', NULL, NULL, 'Chờ duyệt'),
(43, 6, 1, NULL, 5, 'Trải nghiệm đáng đồng tiền, không gian đẹp, sẽ quay lại cùng bạn bè.', '2026-12-06 00:40:00', NULL, NULL, 'Chờ duyệt'),
(44, 11, 3, NULL, 5, 'Tuyệt vời! Nghệ nhân hướng dẫn rất tận tình, cả nhà đều thích.', '2026-12-07 01:56:00', NULL, NULL, 'Chờ duyệt'),
(45, 6, 6, NULL, 3, 'Không gian hơi chật khi ca đông khách.', '2026-12-07 02:12:00', NULL, NULL, 'Chờ duyệt'),
(46, 5, 6, NULL, 4, 'Trải nghiệm tốt, chỗ gửi xe hơi xa.', '2026-12-07 05:29:00', NULL, NULL, 'Chờ duyệt');

-- tin_nhan: 12 dòng
INSERT INTO tin_nhan (MaTinNhan, MaNV, MaKH, NguoiGui, NoiDung, ThoiGian) VALUES
(1, NULL, 6, 'Khách hàng', 'Mình đã nhận được bình gốm rồi, đẹp lắm!', '2026-12-01 18:30:00'),
(2, 4, 6, 'Nhân viên', 'Cảm ơn chị đã chia sẻ ạ! Chị nhớ để lại đánh giá giúp Nét Việt nhé.', '2026-12-01 18:31:00'),
(3, NULL, 7, 'Khách hàng', 'Bé nhà mình 4 tuổi có tham gia làm đèn lồng được không?', '2026-12-07 20:15:00'),
(4, 5, 7, 'Nhân viên', 'Dạ trải nghiệm làm đèn lồng phù hợp cho bé từ 5 tuổi ạ. Với bé 4 tuổi, anh có thể tham khảo hoạt động Vẽ gốm men lam cho gia đình.', '2026-12-07 20:18:00'),
(5, NULL, 7, 'Khách hàng', 'Ok cảm ơn bạn', '2026-12-07 20:19:00'),
(6, NULL, 5, 'Khách hàng', 'Đoàn 12 người có được giảm giá không ạ?', '2026-12-08 08:47:00'),
(7, NULL, 2, 'Khách hàng', 'Cho mình hỏi xưởng gốm có chỗ gửi ô tô không ạ?', '2026-12-08 09:02:00'),
(8, NULL, 2, 'Khách hàng', 'Nhà mình đi 7 chỗ.', '2026-12-08 09:05:00'),
(9, NULL, 1, 'Khách hàng', 'Chào bạn, ca 8h30 ngày 20/12 làm gốm Bát Tràng còn chỗ cho 3 người không ạ? Có 1 bé 8 tuổi.', '2026-12-08 09:12:00'),
(10, 4, 1, 'Nhân viên', 'Dạ chào chị! Ca đó hiện vẫn còn chỗ ạ. Bé 8 tuổi tính vé trẻ em 200.000đ, nghệ nhân sẽ hỗ trợ riêng cho bé.', '2026-12-08 09:14:00'),
(11, NULL, 1, 'Khách hàng', 'Cảm ơn bạn, mình đặt luôn nhé', '2026-12-08 09:17:00'),
(12, 4, 1, 'Nhân viên', 'Dạ vâng ạ. Chị nhập mã NETVIET15 để được giảm 15% cho đơn đầu tiên nhé.', '2026-12-08 09:20:00');

