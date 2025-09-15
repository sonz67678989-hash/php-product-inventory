<?php
session_start();

// بيانات المنتجات (مصفوفة ابتدائية)
$products = [
    [
        "id" => 1,
        "name" => "Laptop",
        "description" => "Dell Core i5",
        "price" => 750,
        "category" => "Electronics"
    ],
    [
        "id" => 2,
        "name" => "Phone",
        "description" => "Samsung A54",
        "price" => 300,
        "category" => "Electronics"
    ]
];

// مصفوفة أخطاء
$errors = [];
$submittedData = [];

// التحقق من الفورم
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedData = [
        "name" => trim($_POST["name"] ?? ""),
        "description" => trim($_POST["description"] ?? ""),
        "price" => trim($_POST["price"] ?? ""),
        "category" => trim($_POST["category"] ?? "")
    ];

    // تحقق من الحقول
    if ($submittedData["name"] === "") {
        $errors["name"] = "اسم المنتج مطلوب";
    }
    if ($submittedData["description"] === "") {
        $errors["description"] = "الوصف مطلوب";
    }
    if ($submittedData["price"] === "" || !is_numeric($submittedData["price"])) {
        $errors["price"] = "السعر يجب أن يكون رقم";
    }
    if ($submittedData["category"] === "") {
        $errors["category"] = "اختر فئة";
    }

    // إذا ما في أخطاء
    if (empty($errors)) {
        $newId = count($products) + 1;
        $products[] = [
            "id" => $newId,
            "name" => htmlspecialchars($submittedData["name"]),
            "description" => htmlspecialchars($submittedData["description"]),
            "price" => (float)$submittedData["price"],
            "category" => htmlspecialchars($submittedData["category"])
        ];

        $_SESSION["success"] = "تمت إضافة المنتج بنجاح";
        $submittedData = [];
    } else {
        $_SESSION["error"] = "يرجى تصحيح الأخطاء بالأسفل";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Product Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

    <h2 class="mb-3">قائمة المنتجات</h2>

    <!-- رسائل -->
    <?php if (!empty($_SESSION["success"])): ?>
        <div class="alert alert-success"><?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION["error"])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?></div>
    <?php endif; ?>

    <!-- جدول المنتجات -->
    <table class="table table-striped">
        <thead>
        <tr>
            <th>#</th><th>الاسم</th><th>الوصف</th><th>السعر</th><th>الفئة</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo $p["id"]; ?></td>
                <td><?php echo $p["name"]; ?></td>
                <td><?php echo $p["description"]; ?></td>
                <td><?php echo number_format($p["price"], 2); ?> $</td>
                <td><?php echo $p["category"]; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- الفورم -->
    <h3 class="mt-4">إضافة منتج جديد</h3>
    <form method="post" class="mt-3">
        <div class="mb-3">
            <label class="form-label">اسم المنتج</label>
            <input type="text" name="name" class="form-control <?php echo isset($errors["name"]) ? "is-invalid" : ""; ?>" 
                   value="<?php echo htmlspecialchars($submittedData["name"] ?? ""); ?>">
            <div class="invalid-feedback"><?php echo $errors["name"] ?? ""; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">الوصف</label>
            <textarea name="description" class="form-control <?php echo isset($errors["description"]) ? "is-invalid" : ""; ?>"><?php echo htmlspecialchars($submittedData["description"] ?? ""); ?></textarea>
            <div class="invalid-feedback"><?php echo $errors["description"] ?? ""; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">السعر</label>
            <input type="text" name="price" class="form-control <?php echo isset($errors["price"]) ? "is-invalid" : ""; ?>" 
                   value="<?php echo htmlspecialchars($submittedData["price"] ?? ""); ?>">
            <div class="invalid-feedback"><?php echo $errors["price"] ?? ""; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">الفئة</label>
            <select name="category" class="form-control <?php echo isset($errors["category"]) ? "is-invalid" : ""; ?>">
                <option value="">-- اختر --</option>
                <?php
                $categories = ["Electronics", "Clothes", "Books"];
                foreach ($categories as $c) {
                    $selected = ($submittedData["category"] ?? "") === $c ? "selected" : "";
                    echo "<option value='$c' $selected>$c</option>";
                }
                ?>
            </select>
            <div class="invalid-feedback"><?php echo $errors["category"] ?? ""; ?></div>
        </div>

        <button type="submit" class="btn btn-primary">إضافة</button>
    </form>
</div>
</body>
</html>
