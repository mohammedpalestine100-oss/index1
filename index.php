<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager - Dynamic Web Application</title>

    <!-- تضمين Bootstrap لإدارة التنسيق والمكوّنات الجاهزة -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- تضمين Font Awesome لاستخدام الأيقونات -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">

    <style>
        /* ====== إعدادات عامة للمظهر ====== */
        body {
            background-color: #f8f9fa; /* خلفية خفيفة للصفحة */
        }
        .product-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1); /* ظل خفيف للبطاقات */
        }
        .header-section {
            /* تدرج لوني جذاب للعنوان العلوي */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
        }
        .btn-gradient {
            /* زر بتدرج لوني */
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
        }
        .btn-gradient:hover {
            /* تأثير تحويم للزر المتدرج */
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
            color: white;
        }
        .table th {
            /* ترويسة الجدول بتدرج لوني ونص أبيض */
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
        }
        .form-control:focus {
            /* إبراز الحقل عند التركيز عليه */
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .alert-custom {
            /* تنسيق تنبيهات لطيف */
            border-radius: 10px;
            border: none;
        }
        .product-image {
            /* صورة مصغّرة للمنتج داخل الجدول */
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .action-buttons {
            /* ترتيب أزرار الإجراءات داخل الجدول */
            display: flex;
            gap: 5px;
        }
        .price-display {
            /* إبراز السعر بلون أخضر */
            font-weight: bold;
            color: #28a745;
        }
        .stock-badge {
            /* حجم خط شارة المخزون */
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <!-- ====== قسم العنوان العلوي (Hero/Header) ====== -->
    <div class="header-section">
    <div class="container">
    <div class="row align-items-center">
    <div class="col-md-6">
    <!-- عنوان التطبيق والأيقونة -->
     <h1 class="mb-0"><i class="fas fa-box-open me-2"></i>Product Manager</h1>
     <p class="mb-0 mt-2">Manage your product inventory with ease</p>
    </div>
        <div class="col-md-6 text-md-end">
        <!-- زر لإظهار نموذج إضافة منتج جديد -->
        <button class="btn btn-light btn-lg" onclick="showAddForm()">
        <i class="fas fa-plus me-2"></i>Add New Product
                    </button>
    </div>
    </div>
     </div>
    </div>

    <!-- ====== الحاوية الرئيسية للمحتوى ====== -->
    <div class="container mt-4">
        <!-- منطقة رسائل التنبيه الديناميكية (نجاح/خطأ) -->
        <div id="alertContainer"></div>

        <!-- ====== بطاقات الإحصائيات السريعة ====== -->
        <div class="row mb-4">
            <!-- إجمالي عدد المنتجات -->
        <div class="col-md-3">
        <div class="card bg-primary text-white">
        <div class="card-body">
         <div class="d-flex justify-content-between">
        <div>
        <h4 id="totalProducts">0</h4>
         <small>Total Products</small>
          </div>
           <i class="fas fa-boxes fa-2x opacity-75"></i>
             </div>
          </div>
         </div>
            </div>
            <!-- عدد المنتجات المتوفرة (stock>0 وحالة active) -->
            <div class="col-md-3">
             <div class="card bg-success text-white">
            <div class="card-body">
            <div class="d-flex justify-content-between">
            <div>
            <h4 id="inStockProducts">0</h4>
            <small>In Stock</small>
            </div>
            <i class="fas fa-check-circle fa-2x opacity-75"></i>
             </div>
            </div>
             </div>
            </div>
            <!-- عدد المنتجات ذات المخزون المنخفض (0<stock<=10) -->
            <div class="col-md-3">
            <div class="card bg-warning text-white">
            <div class="card-body">
             <div class="d-flex justify-content-between">
            <div>
             <h4 id="lowStockProducts">0</h4>
             <small>Low Stock</small>
            </div>
             <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
            </div>
            </div>
            </div>
            </div>
            <!-- القيمة الإجمالية للمخزون (مجموع السعر * الكمية) -->
            <div class="col-md-3">
            <div class="card bg-info text-white">
            <div class="card-body">
            <div class="d-flex justify-content-between">
            <div>
            <h4 id="totalValue">$0</h4>
            <small>Total Value</small>
            </div>
            <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
            </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ====== نموذج إضافة/تعديل المنتج (مخفي افتراضياً) ====== -->
        <div class="row mb-4" id="productFormSection" style="display: none;">
            <div class="col-12">
                <div class="product-card p-4">
                    <!-- عنوان النموذج + زر إغلاق -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 id="formTitle"><i class="fas fa-plus-circle me-2"></i>Add New Product</h3>
                        <button type="button" class="btn btn-outline-secondary" onclick="hideForm()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- نستخدم novalidate لأن التحقق مخصص عبر JavaScript -->
                    <form id="productForm" novalidate>
                    <div class="row">
                            <!-- اسم المنتج (إلزامي) -->
                    <div class="col-md-6">
                     <div class="mb-3">
                     <label for="productName" class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="productName" required>
                    <div class="invalid-feedback">Please provide a valid product name (at least 2 characters).</div>
                                </div>
                            </div>
                            <!-- تصنيف المنتج (إلزامي) -->
                            <div class="col-md-6">
                             <div class="mb-3">
                            <label for="productCategory" class="form-label">Category <span class="text-danger">*</span></label>
                             <select class="form-control" id="productCategory" required>
                            <option value="">Select a category</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Home & Garden">Home & Garden</option>
                            <option value="Sports">Sports</option>
                            <option value="Books">Books</option>
                             <option value="Food & Beverages">Food & Beverages</option>
                            <option value="Other">Other</option>
                             </select>
                            <div class="invalid-feedback">Please select a category.</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- سعر المنتج (إلزامي) -->
                        <div class="col-md-4">
                        <div class="mb-3">
                        <label for="productPrice" class="form-label">Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="productPrice" step="0.01" min="0" required>
                        <div class="invalid-feedback">Please provide a valid price (greater than 0).</div>
                        </div>
                        </div>
                         </div>
                            <!-- كمية المخزون (إلزامي) -->
                        <div class="col-md-4">
                         <div class="mb-3">
                        <label for="productStock" class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="productStock" min="0" required>
                        <div class="invalid-feedback">Please provide a valid stock quantity (0 or greater).</div>
                        </div>
                        </div>
                        <!-- SKU مع شرح أنه اختياري -->
                        <div class="col-md-4">
                        <div class="mb-3">
                        <label for="productSku" class="form-label">SKU</label>
                        <input type="text" class="form-control" id="productSku" placeholder="Product SKU">
                        <div class="form-text">Optional: Stock Keeping Unit identifier</div>
                        </div>
                        </div>
                        </div>
                        
                        <div class="row">
                            <!-- رابط صورة المنتج (اختياري) -->
                            <div class="col-md-6">
                            <div class="mb-3">
                            <label for="productImage" class="form-label">Product Image URL</label>
                            <input type="url" class="form-control" id="productImage" placeholder="https://example.com/image.jpg">
                            <div class="invalid-feedback">Please provide a valid URL.</div>
                            </div>
                            </div>
                            <!-- حالة المنتج (نشط/غير نشط/متوقف) -->
                            <div class="col-md-6">
                            <div class="mb-3">
                            <label for="productStatus" class="form-label">Status</label>
                            <select class="form-control" id="productStatus">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="discontinued">Discontinued</option>
                            </select>
                            </div>
                            </div>
                        </div>
                        
                        <!-- وصف المنتج (اختياري) -->
                        <div class="mb-3">
                            <label for="productDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="productDescription" rows="3" placeholder="Product description..."></textarea>
                        </div>
                        
                        <!-- أزرار التحكم بالنموذج: حفظ / إلغاء / تفريغ -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gradient">
                                <i class="fas fa-save me-2"></i><span id="submitButtonText">Add Product</span>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="hideForm()">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="clearForm()" id="clearButton">
                                <i class="fas fa-eraser me-2"></i>Clear Form
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ====== البحث والفلترة أعلى الجدول ====== -->
        <div class="row mb-3">
            <!-- حقل البحث النصي (يبحث في الاسم/التصنيف/الوصف/الـSKU) -->
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search products...">
                </div>
            </div>
            <!-- فلترة حسب التصنيف -->
            <div class="col-md-3">
                <select class="form-control" id="categoryFilter">
                    <option value="">All Categories</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Home & Garden">Home & Garden</option>
                    <option value="Sports">Sports</option>
                    <option value="Books">Books</option>
                    <option value="Food & Beverages">Food & Beverages</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <!-- فلترة حسب الحالة -->
            <div class="col-md-3">
                <select class="form-control" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="discontinued">Discontinued</option>
                </select>
            </div>
        </div>

        <!-- ====== جدول عرض المنتجات ====== -->
        <div class="product-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>SKU</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <!-- يتم ملء الجسم ديناميكياً من JavaScript -->
                    <tbody id="productTableBody">
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No products found. Click "Add New Product" to get started!</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ====== تضمين Bootstrap JS (للتنبيهات والمكونات التفاعلية) ====== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ============================================================
        //            نظام إدارة المنتجات (Vanilla JavaScript)
        //  - حفظ البيانات محلياً باستخدام localStorage
        //  - إضافة/تعديل/حذف/بحث/فلترة/إحصاءات
        // ============================================================

        class ProductManager {
            constructor() {
                // تحميل البيانات من التخزين المحلي أو إنشاء مصفوفة فارغة
                this.products = this.loadProducts();

                // editingId يحدد إن كنا في وضع تعديل منتج معيّن (null يعني إضافة جديدة)
                this.editingId = null;

                // تهيئة الأحداث ورسم البيانات والإحصاءات عند البدء
                this.init();
            }

            init() {
                // ربط أحداث الواجهة (النموذج + البحث + الفلاتر)
                this.bindEvents();

                // رسم جدول المنتجات لأول مرة
                this.renderProducts();

                // تحديث البطاقات الإحصائية
                this.updateStatistics();
            }

            bindEvents() {
                // حدث إرسال النموذج: منع الإرسال الافتراضي واستدعاء المعالجة المخصصة
                document.getElementById('productForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleFormSubmit();
                });

                // البحث النصي: إعادة الرسم عند كل إدخال
                document.getElementById('searchInput').addEventListener('input', () => this.renderProducts());

                // تغيير الفلاتر: إعادة الرسم عند التغيير
                document.getElementById('categoryFilter').addEventListener('change', () => this.renderProducts());
                document.getElementById('statusFilter').addEventListener('change', () => this.renderProducts());

                // التحقق من رابط الصورة عند فقدان التركيز عن الحقل
                // ملاحظة: الدالة لا تعتمد على this هنا بشكل حرج
                document.getElementById('productImage').addEventListener('blur', this.validateImageUrl);
            }

            loadProducts() {
                // استرجاع المصفوفة من localStorage أو إرجاع مصفوفة فارغة
                const stored = localStorage.getItem('products');
                return stored ? JSON.parse(stored) : [];
            }

            saveProducts() {
                // حفظ المصفوفة الحالية في localStorage
                localStorage.setItem('products', JSON.stringify(this.products));
            }

            generateId() {
                // توليد معرف فريد مبني على الوقت + قيمة عشوائية
                return Date.now().toString(36) + Math.random().toString(36).substr(2);
            }

            showAlert(message, type = 'success') {
                // إظهار رسالة تنبيه Bootstrap داخل alertContainer ثم إغلاقها تلقائياً
                const alertContainer = document.getElementById('alertContainer');
                const alertId = 'alert-' + Date.now();
                
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show alert-custom" id="${alertId}" role="alert">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                
                alertContainer.innerHTML = alertHtml;
                
                // إغلاق تلقائي بعد 5 ثوانٍ
                setTimeout(() => {
                    const alert = document.getElementById(alertId);
                    if (alert) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            }

            validateForm() {
                // قراءة عناصر النموذج والقيم
                const form = document.getElementById('productForm');
                const name = document.getElementById('productName').value.trim();
                const category = document.getElementById('productCategory').value;
                const price = parseFloat(document.getElementById('productPrice').value);
                const stock = parseInt(document.getElementById('productStock').value);
                const imageUrl = document.getElementById('productImage').value.trim();

                let isValid = true;

                // إعادة تعيين حالة التحقق لجميع الحقول
                form.querySelectorAll('.form-control, .form-select').forEach(field => {
                    field.classList.remove('is-valid', 'is-invalid');
                });

                // تحقق الاسم: على الأقل حرفان
                if (name.length < 2) {
                    document.getElementById('productName').classList.add('is-invalid');
                    isValid = false;
                } else {
                    document.getElementById('productName').classList.add('is-valid');
                }

                // تحقق التصنيف: غير فارغ
                if (!category) {
                    document.getElementById('productCategory').classList.add('is-invalid');
                    isValid = false;
                } else {
                    document.getElementById('productCategory').classList.add('is-valid');
                }

                // تحقق السعر: رقم أكبر من صفر
                if (isNaN(price) || price <= 0) {
                    document.getElementById('productPrice').classList.add('is-invalid');
                    isValid = false;
                } else {
                    document.getElementById('productPrice').classList.add('is-valid');
                }

                // تحقق المخزون: رقم ≥ صفر
                if (isNaN(stock) || stock < 0) {
                    document.getElementById('productStock').classList.add('is-invalid');
                    isValid = false;
                } else {
                    document.getElementById('productStock').classList.add('is-valid');
                }

                // تحقق عنوان الصورة (اختياري): إن وُجد يجب أن يكون URL صالح
                if (imageUrl && !this.isValidUrl(imageUrl)) {
                    document.getElementById('productImage').classList.add('is-invalid');
                    isValid = false;
                } else if (imageUrl) {
                    document.getElementById('productImage').classList.add('is-valid');
                }

                // تحقق تكرار SKU: غير مسموح تكراره بين المنتجات (إلا لو نفس المنتج عند التعديل)
                const sku = document.getElementById('productSku').value.trim();
                if (sku && this.isDuplicateSku(sku, this.editingId)) {
                    document.getElementById('productSku').classList.add('is-invalid');
                    document.getElementById('productSku').nextElementSibling.textContent = 'SKU already exists';
                    isValid = false;
                } else if (sku) {
                    document.getElementById('productSku').classList.add('is-valid');
                }

                return isValid;
            }

            isValidUrl(string) {
                // دالة مساعدة للتحقق من تركيب الرابط URL
                try {
                    new URL(string);
                    return true;
                } catch (_) {
                    return false;
                }
            }

            isDuplicateSku(sku, excludeId = null) {
                // التحقق من وجود SKU مكرر مع استثناء المنتج الجاري تعديله
                return this.products.some(product => 
                    product.sku === sku && product.id !== excludeId
                );
            }

            validateImageUrl() {
                // التحقق من أن الرابط يشير لصورة يمكن تحميلها (onload/onerror)
                const imageInput = document.getElementById('productImage');
                const url = imageInput.value.trim();
                
                if (url && this.isValidUrl(url)) {
                    const img = new Image();
                    img.onload = () => {
                        imageInput.classList.remove('is-invalid');
                        imageInput.classList.add('is-valid');
                    };
                    img.onerror = () => {
                        imageInput.classList.remove('is-valid');
                        imageInput.classList.add('is-invalid');
                    };
                    img.src = url;
                }
            }

            handleFormSubmit() {
                // معالجة النقر على "حفظ" (إضافة/تعديل)
                if (!this.validateForm()) {
                    this.showAlert('Please correct the errors in the form before submitting.', 'danger');
                    return;
                }

                // تجميع بيانات النموذج في كائن واحد
                const formData = {
                    name: document.getElementById('productName').value.trim(),
                    category: document.getElementById('productCategory').value,
                    price: parseFloat(document.getElementById('productPrice').value),
                    stock: parseInt(document.getElementById('productStock').value),
                    sku: document.getElementById('productSku').value.trim() || this.generateSku(), // توليد SKU تلقائياً إذا لم يُدخل
                    image: document.getElementById('productImage').value.trim() || 'https://via.placeholder.com/150',
                    status: document.getElementById('productStatus').value,
                    description: document.getElementById('productDescription').value.trim(),
                    createdAt: new Date().toISOString(),
                    updatedAt: new Date().toISOString()
                };

                if (this.editingId) {
                    // وضع التعديل: تحديث المنتج الحالي مع الاحتفاظ بـ createdAt
                    const index = this.products.findIndex(p => p.id === this.editingId);
                    if (index !== -1) {
                        formData.id = this.editingId;
                        formData.createdAt = this.products[index].createdAt;
                        this.products[index] = formData;
                        this.showAlert('Product updated successfully!', 'success');
                    }
                } else {
                    // وضع الإضافة: إنشاء id جديد ودفعه للمصفوفة
                    formData.id = this.generateId();
                    this.products.push(formData);
                    this.showAlert('Product added successfully!', 'success');
                }

                // حفظ ثم إعادة الرسم والتحديث وإخفاء النموذج
                this.saveProducts();
                this.renderProducts();
                this.updateStatistics();
                this.hideForm();
            }

            generateSku() {
                // توليد SKU بسيط معتمد على الطابع الزمني
                return 'SKU-' + Date.now().toString(36).toUpperCase();
            }

            showAddForm() {
                // تهيئة النموذج لوضع "إضافة"
                this.editingId = null;
                document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Product';
                document.getElementById('submitButtonText').textContent = 'Add Product';
                document.getElementById('productFormSection').style.display = 'block';
                document.getElementById('productName').focus();
                this.clearValidation();
            }

            showEditForm(id) {
                // فتح النموذج بوضع "تعديل" وملء الحقول بقيم المنتج
                const product = this.products.find(p => p.id === id);
                if (!product) return;

                this.editingId = id;
                document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Product';
                document.getElementById('submitButtonText').textContent = 'Update Product';
                
                // تعبئة الحقول من المنتج المحدد
                document.getElementById('productName').value = product.name;
                document.getElementById('productCategory').value = product.category;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productStock').value = product.stock;
                document.getElementById('productSku').value = product.sku;
                document.getElementById('productImage').value = product.image;
                document.getElementById('productStatus').value = product.status;
                document.getElementById('productDescription').value = product.description || '';

                document.getElementById('productFormSection').style.display = 'block';
                document.getElementById('productName').focus();
                this.clearValidation();
            }

            hideForm() {
                // إخفاء النموذج وإعادة الضبط
                document.getElementById('productFormSection').style.display = 'none';
                this.clearForm();
                this.editingId = null;
            }

            clearForm() {
                // تفريغ جميع حقول النموذج (دون تغيير البنية)
                document.getElementById('productForm').reset();
                this.clearValidation();
            }

            clearValidation() {
                // إزالة حالات is-valid/is-invalid من كل الحقول
                const form = document.getElementById('productForm');
                form.querySelectorAll('.form-control, .form-select').forEach(field => {
                    field.classList.remove('is-valid', 'is-invalid');
                });
            }

            deleteProduct(id) {
                // حذف منتج بعد تأكيد المستخدم
                if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                    this.products = this.products.filter(p => p.id !== id);
                    this.saveProducts();
                    this.renderProducts();
                    this.updateStatistics();
                    this.showAlert('Product deleted successfully!', 'success');
                }
            }

            getFilteredProducts() {
                // تطبيق البحث النصي والفلترة حسب التصنيف/الحالة
                const search = document.getElementById('searchInput').value.toLowerCase();
                const categoryFilter = document.getElementById('categoryFilter').value;
                const statusFilter = document.getElementById('statusFilter').value;

                return this.products.filter(product => {
                    // يطابق البحث أي حقل من التالية
                    const matchesSearch = product.name.toLowerCase().includes(search) ||
                                        product.category.toLowerCase().includes(search) ||
                                        product.sku.toLowerCase().includes(search) ||
                                        (product.description && product.description.toLowerCase().includes(search));
                    
                    // مطابقة الفلاتر المحددة (إن وُجدت)
                    const matchesCategory = !categoryFilter || product.category === categoryFilter;
                    const matchesStatus = !statusFilter || product.status === statusFilter;

                    return matchesSearch && matchesCategory && matchesStatus;
                });
            }

            renderProducts() {
                // بناء صفوف الجدول اعتماداً على النتائج المفلترة
                const tbody = document.getElementById('productTableBody');
                const filteredProducts = this.getFilteredProducts();

                if (filteredProducts.length === 0) {
                    // رسالة لطيفة عند عدم وجود نتائج
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No products found matching your criteria.</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                // إنشاء الصفوف ديناميكياً باستخدام template literals
                tbody.innerHTML = filteredProducts.map(product => `
                    <tr>
                        <td>
                            <img src="${product.image}" alt="${product.name}" class="product-image" 
                                 onerror="this.src='https://via.placeholder.com/60?text=No+Image'">
                        </td>
                        <td>
                            <strong>${product.name}</strong>
                            ${product.description ? `<br><small class="text-muted">${product.description.substring(0, 50)}${product.description.length > 50 ? '...' : ''}</small>` : ''}
                        </td>
                        <td><span class="badge bg-secondary">${product.category}</span></td>
                        <td><span class="price-display">$${product.price.toFixed(2)}</span></td>
                        <td>
                            <span class="badge ${product.stock > 10 ? 'bg-success' : product.stock > 0 ? 'bg-warning' : 'bg-danger'} stock-badge">
                                ${product.stock} units
                            </span>
                        </td>
                        <td><code>${product.sku}</code></td>
                        <td>
                            <span class="badge ${
                                product.status === 'active' ? 'bg-success' : 
                                product.status === 'inactive' ? 'bg-warning' : 'bg-danger'
                            }">
                                ${product.status.charAt(0).toUpperCase() + product.status.slice(1)}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-outline-primary" onclick="productManager.showEditForm('${product.id}')" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="productManager.deleteProduct('${product.id}')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            updateStatistics() {
                // حساب القيم الخاصة بالبطاقات الإحصائية
                const totalProducts = this.products.length;
                const inStockProducts = this.products.filter(p => p.stock > 0 && p.status === 'active').length;
                const lowStockProducts = this.products.filter(p => p.stock <= 10 && p.stock > 0).length;
                const totalValue = this.products.reduce((sum, p) => sum + (p.price * p.stock), 0);

                // عرض النتائج في عناصر الواجهة
                document.getElementById('totalProducts').textContent = totalProducts;
                document.getElementById('inStockProducts').textContent = inStockProducts;
                document.getElementById('lowStockProducts').textContent = lowStockProducts;
                document.getElementById('totalValue').textContent = '$' + totalValue.toFixed(2);
            }
        }

        // ====== دوال عامة للوصول من أزرار HTML (بدون تغيير منطق الكلاس) ======
        function showAddForm() {
            productManager.showAddForm();
        }

        function hideForm() {
            productManager.hideForm();
        }

        function clearForm() {
            productManager.clearForm();
        }

        // ====== إنشاء مثيل واحد من مدير المنتجات على مستوى الصفحة ======
        const productManager = new ProductManager();

        // ====== إضافة منتجات تجريبية أول مرة فقط (لتجربة الواجهة بسرعة) ======
        if (productManager.products.length === 0) {
            const sampleProducts = [
                {
                    id: productManager.generateId(),
                    name: "Wireless Bluetooth Headphones",
                    category: "Electronics",
                    price: 79.99,
                    stock: 25,
                    sku: "WBH-001",
                    image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=150&h=150&fit=crop",
                    status: "active",
                    description: "High-quality wireless headphones with noise cancellation",
                    createdAt: new Date().toISOString(),
                    updatedAt: new Date().toISOString()
                },
                {
                    id: productManager.generateId(),
                    name: "Cotton T-Shirt",
                    category: "Clothing",
                    price: 19.99,
                    stock: 50,
                    sku: "CT-002",
                    image: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=150&h=150&fit=crop",
                    status: "active",
                    description: "Comfortable 100% cotton t-shirt available in multiple colors",
                    createdAt: new Date().toISOString(),
                    updatedAt: new Date().toISOString()
                },
                {
                    id: productManager.generateId(),
                    name: "Smart Water Bottle",
                    category: "Sports",
                    price: 34.99,
                    stock: 8,
                    sku: "SWB-003",
                    image: "https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=150&h=150&fit=crop",
                    status: "active",
                    description: "Smart bottle that tracks your water intake",
                    createdAt: new Date().toISOString(),
                    updatedAt: new Date().toISOString()
                }
            ];
            
            // حفظ المنتجات التجريبية ثم إعادة الرسم والتحديث
            productManager.products = sampleProducts;
            productManager.saveProducts();
            productManager.renderProducts();
            productManager.updateStatistics();
        }
    </script>
</body>
</html>
