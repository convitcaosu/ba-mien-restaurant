<?php
include 'include/connect_db.php';

class MonanController
{
    public function index()
    {
        global $conn;
        $sql = "SELECT ma.*, dm.ten AS ten_danh_muc, vm.ten AS ten_vung_mien 
                FROM MON_AN ma
                JOIN DANH_MUC dm ON ma.id_danh_muc = dm.id
                JOIN VUNG_MIEN vm ON ma.id_vung_mien = vm.id";
        $result = $conn->query($sql);
        $monans = $result->fetch_all(MYSQLI_ASSOC);
        include 'views/monan/index.php';
    }

    public function create()
    {
        global $conn;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ten = $_POST['ten_mon_an'] ?? null;
            $gia = $_POST['gia'] ?? null;
            $mo_ta = $_POST['mo_ta'] ?? null;
            $id_danh_muc = $_POST['id_danh_muc'] ?? null;
            $id_vung_mien = $_POST['id_vung_mien'] ?? null;
            $trang_thai = $_POST['trang_thai'] ?? 'con_mon';
            $dac_trung = isset($_POST['dac_trung']) ? 1 : 0;

            // Kiểm tra các giá trị bắt buộc
            if ($ten === null || $gia === null || $id_danh_muc === null || $id_vung_mien === null) {
                $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin bắt buộc!";
                header("Location: index.php?controller=monan&action=create");
                exit();
            }

            // Xử lý upload hình ảnh
            $hinh_anh = $this->uploadImage();
            if ($hinh_anh === false) {
                header("Location: index.php?controller=monan&action=create");
                exit();
            }

            $sql = "INSERT INTO MON_AN (ten, gia, mo_ta, id_danh_muc, id_vung_mien, hinh_anh, trang_thai, dac_trung) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sdisisss", $ten, $gia, $mo_ta, $id_danh_muc, $id_vung_mien, $hinh_anh, $trang_thai, $dac_trung);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Thêm món ăn thành công!";
            } else {
                $_SESSION['error'] = "Thêm món ăn thất bại! " . $conn->error;
            }
            $stmt->close();
            header("Location: index.php?controller=monan&action=index");
            exit();
        }
        
        // Lấy danh sách danh mục và vùng miền
        $danhmuc_sql = "SELECT * FROM DANH_MUC";
        $vungmien_sql = "SELECT * FROM VUNG_MIEN";
        $danhmuc_result = $conn->query($danhmuc_sql);
        $vungmien_result = $conn->query($vungmien_sql);
        
        include 'views/monan/create.php';
    }

    public function edit()
    {
        global $conn;
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = "ID không hợp lệ!";
            header("Location: index.php?controller=monan&action=index");
            exit();
        }
        
        $sql = "SELECT * FROM MON_AN WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $monan = $stmt->get_result()->fetch_assoc();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ten = $_POST['ten'];
            $gia = $_POST['gia'];
            $mo_ta = $_POST['mo_ta'];
            $id_danh_muc = $_POST['id_danh_muc'];
            $id_vung_mien = $_POST['id_vung_mien'];
            $trang_thai = $_POST['trang_thai'];
            $dac_trung = isset($_POST['dac_trung']) ? 1 : 0;
            
            // Xử lý upload hình ảnh mới (nếu có)
            $hinh_anh = $monan['hinh_anh'];
            if (!empty($_FILES['hinh_anh']['name'])) {
                $new_image = $this->uploadImage();
                if ($new_image !== false) {
                    $hinh_anh = $new_image;
                    // Xóa ảnh cũ nếu có
                    if (!empty($monan['hinh_anh'])) {
                        $this->deleteImage($monan['hinh_anh']);
                    }
                }
            }

            $sql = "UPDATE MON_AN SET 
                    ten = ?, gia = ?, mo_ta = ?, id_danh_muc = ?, id_vung_mien = ?, 
                    hinh_anh = ?, trang_thai = ?, dac_trung = ? 
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sdisisssi", $ten, $gia, $mo_ta, $id_danh_muc, $id_vung_mien, 
                             $hinh_anh, $trang_thai, $dac_trung, $id);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Cập nhật món ăn thành công!";
            } else {
                $_SESSION['error'] = "Cập nhật món ăn thất bại!";
            }
            $stmt->close();
            header("Location: index.php?controller=monan&action=index");
            exit();
        }
        
        // Lấy danh sách danh mục và vùng miền
        $danhmuc_sql = "SELECT * FROM DANH_MUC";
        $vungmien_sql = "SELECT * FROM VUNG_MIEN";
        $danhmuc_result = $conn->query($danhmuc_sql);
        $vungmien_result = $conn->query($vungmien_sql);
        
        include 'views/monan/edit.php';
    }

    public function delete()
    {
        global $conn;
        $id = $_GET['id'] ?? null;

        if ($id) {
            // Lấy thông tin hình ảnh trước khi xóa
            $sql = "SELECT hinh_anh FROM MON_AN WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $monan = $result->fetch_assoc();
            $stmt->close();

            // Xóa món ăn
            $stmt2 = $conn->prepare("DELETE FROM MON_AN WHERE id = ?");
            $stmt2->bind_param("i", $id);
            
            if ($stmt2->execute()) {
                // Xóa hình ảnh nếu có
                if (!empty($monan['hinh_anh'])) {
                    $this->deleteImage($monan['hinh_anh']);
                }
                $_SESSION['success'] = "Xóa món ăn thành công!";
            } else {
                $_SESSION['error'] = "Xóa món ăn thất bại!";
            }
            $stmt2->close();
        } else {
            $_SESSION['error'] = "Không có ID để xóa.";
        }

        header("Location: index.php?controller=monan&action=index");
        exit();
    }

    private function uploadImage()
    {
        if (!isset($_FILES['hinh_anh']) || $_FILES['hinh_anh']['error'] !== UPLOAD_ERR_OK) {
            return null; // Không có file upload hoặc có lỗi
        }

        $target_dir = "../img/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Kiểm tra loại file
        $file_type = strtolower(pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['error'] = "Chỉ chấp nhận file ảnh JPG, JPEG, PNG & GIF.";
            return false;
        }

        // Tạo tên file mới để tránh trùng lặp
        $new_filename = uniqid() . '.' . $file_type;
        $target_file = $target_dir . $new_filename;

        // Kiểm tra kích thước file (tối đa 2MB)
        if ($_FILES['hinh_anh']['size'] > 2000000) {
            $_SESSION['error'] = "File ảnh quá lớn (tối đa 2MB).";
            return false;
        }

        // Di chuyển file upload vào thư mục đích
        if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_file)) {
            return $new_filename;
        } else {
            $_SESSION['error'] = "Có lỗi khi upload file ảnh.";
            return false;
        }
    }

    private function deleteImage($filename)
    {
        $file_path = "/3mien_restaurant/user/img/" . $filename;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
}