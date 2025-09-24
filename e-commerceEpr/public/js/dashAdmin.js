document.addEventListener('DOMContentLoaded', function() {
            // Initialize variables
            const sidebar = document.getElementById('sidebar');
            const menuItems = document.querySelectorAll('.menu-item');
            const dashboardSections = document.querySelectorAll('.dashboard-section');
            const pageTitle = document.getElementById('page-title');
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            // Modal elements
            const modal = document.getElementById('payment-proof-modal');
            const modalImage = document.getElementById('modal-image');
            const closeModal = document.getElementById('close-modal');
            const closeModalBtn = document.getElementById('close-modal-btn');
            const downloadProof = document.getElementById('download-proof');
            
            // Product variation elements
            const variationTabs = document.querySelectorAll('.variation-tab');
            const variationContents = document.querySelectorAll('.variation-content');
            
            // Color variation elements
            const colorsList = document.getElementById('colors-list');
            const colorsCount = document.getElementById('colors-count');
            const addColorBtn = document.getElementById('add-color-btn');
            const colorForm = document.getElementById('color-form');
            const colorPicker = document.getElementById('color-picker');
            const colorInput = document.getElementById('color-input');
            const colorName = document.getElementById('color-name');
            const cancelColorBtn = document.getElementById('cancel-color-btn');
            const saveColorBtn = document.getElementById('save-color-btn');
            
            // Model variation elements
            const modelsList = document.getElementById('models-list');
            const modelsCount = document.getElementById('models-count');
            const addModelBtn = document.getElementById('add-model-btn');
            const modelForm = document.getElementById('model-form');
            const modelName = document.getElementById('model-name');
            const cancelModelBtn = document.getElementById('cancel-model-btn');
            const saveModelBtn = document.getElementById('save-model-btn');
            
            // Size variation elements
            const sizesList = document.getElementById('sizes-list');
            const sizesCount = document.getElementById('sizes-count');
            const addSizeBtn = document.getElementById('add-size-btn');
            const sizeForm = document.getElementById('size-form');
            const sizeName = document.getElementById('size-name');
            const cancelSizeBtn = document.getElementById('cancel-size-btn');
            const saveSizeBtn = document.getElementById('save-size-btn');
            
            // Offline sales elements
            const productSearch = document.getElementById('product-search');
            const categoryFilter = document.getElementById('category-filter');
            const productList = document.getElementById('product-list');
            const selectedProduct = document.getElementById('selected-product');
            const changeProduct = document.getElementById('change-product');
            const selectedProductImage = document.getElementById('selected-product-image');
            const selectedProductName = document.getElementById('selected-product-name');
            const selectedProductCategory = document.getElementById('selected-product-category');
            const selectedProductPrice = document.getElementById('selected-product-price');
            const selectedModel = document.getElementById('selected-model');
            const selectedColor = document.getElementById('selected-color');
            const selectedSize = document.getElementById('selected-size');
            const selectedQuantity = document.getElementById('selected-quantity');
            const totalPrice = document.getElementById('total-price');
            const completeSale = document.getElementById('complete-sale');
            
            // Product variations data
            let productColors = [];
            let productModels = [];
            let productSizes = [];
            const maxVariations = 10;
            
            // Sample products data
            const sampleProducts = [
                {
                    id: 1,
                    name: 'Smartwatch Premium',
                    category: 'Elektronik',
                    price: 1299000,
                    image: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80',
                    colors: [
                        { hex: '#000000', name: 'Hitam' },
                        { hex: '#ffffff', name: 'Putih' },
                        { hex: '#ff0000', name: 'Merah' }
                    ],
                    models: ['Premium'],
                    sizes: ['42mm']
                },
                {
                    id: 2,
                    name: 'Headphone Wireless',
                    category: 'Elektronik',
                    price: 899000,
                    image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80',
                    colors: [
                        { hex: '#000000', name: 'Hitam' },
                        { hex: '#0000ff', name: 'Biru' }
                    ],
                    models: ['Pro'],
                    sizes: ['-']
                },
                {
                    id: 3,
                    name: 'Sepatu Sneakers',
                    category: 'Fashion',
                    price: 549000,
                    image: 'https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80',
                    colors: [
                        { hex: '#ffffff', name: 'Putih' },
                        { hex: '#000000', name: 'Hitam' },
                        { hex: '#ff0000', name: 'Merah' },
                        { hex: '#0000ff', name: 'Biru' },
                        { hex: '#00ff00', name: 'Hijau' }
                    ],
                    models: ['Sport'],
                    sizes: ['40', '41', '42']
                },
                {
                    id: 4,
                    name: 'Kamera Digital',
                    category: 'Elektronik',
                    price: 3499000,
                    image: 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80',
                    colors: [
                        { hex: '#000000', name: 'Hitam' }
                    ],
                    models: ['Pro'],
                    sizes: ['-']
                },
                {
                    id: 5,
                    name: 'Laptop Gaming',
                    category: 'Elektronik',
                    price: 15999000,
                    image: 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80',
                    colors: [
                        { hex: '#808080', name: 'Abu-abu' }
                    ],
                    models: ['Gaming Pro'],
                    sizes: ['15"', '17"']
                }
            ];
            
            // Selected product for offline sales
            let currentSelectedProduct = null;
            
            // Menu navigation
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Update active menu item
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Get section name
                    const sectionName = this.getAttribute('data-section');
                    if (sectionName) {
                        // Update page title
                        pageTitle.textContent = this.querySelector('span').textContent;
                        
                        // Show corresponding section
                        dashboardSections.forEach(section => {
                            section.classList.remove('active');
                        });
                        document.getElementById(sectionName).classList.add('active');
                        
                        // Initialize offline sales if section is offline-sales
                        if (sectionName === 'offline-sales') {
                            renderProductList();
                        }
                    }
                });
            });
            
            // Mobile menu toggle
            const mobileMenuToggle = document.createElement('button');
            mobileMenuToggle.className = 'mobile-menu-toggle';
            mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
            mobileMenuToggle.style.cssText = `
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background-color: #00bcd4;
                color: white;
                border: none;
                border-radius: 6px;
                width: 40px;
                height: 40px;
                display: none;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            `;
            
            document.body.appendChild(mobileMenuToggle);
            
            mobileMenuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
            
            // Show mobile menu toggle on small screens
            function checkScreenSize() {
                if (window.innerWidth <= 768) {
                    mobileMenuToggle.style.display = 'flex';
                } else {
                    mobileMenuToggle.style.display = 'none';
                    sidebar.classList.remove('active');
                }
            }
            
            window.addEventListener('resize', checkScreenSize);
            checkScreenSize();
            
            // Toast notification function
            function showToast(message, type = 'success') {
                toastMessage.textContent = message;
                toast.className = 'toast show ' + type;
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }
            
            // Modal functions
            function openModal(imageSrc) {
                modalImage.src = imageSrc;
                modal.classList.add('active');
            }
            
            function closeModalFunc() {
                modal.classList.remove('active');
            }
            
            closeModal.addEventListener('click', closeModalFunc);
            closeModalBtn.addEventListener('click', closeModalFunc);
            
            // Download proof function
            downloadProof.addEventListener('click', function() {
                const link = document.createElement('a');
                link.href = modalImage.src;
                link.download = 'bukti-transfer.jpg';
                link.click();
                showToast('Bukti transfer berhasil diunduh', 'success');
            });
            
            // Variation tabs functionality
            variationTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Update active tab
                    variationTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show corresponding content
                    const variationType = this.getAttribute('data-variation');
                    variationContents.forEach(content => {
                        content.classList.remove('active');
                    });
                    document.getElementById(`${variationType}-content`).classList.add('active');
                });
            });
            
            // Color variation functions
            function updateColorsCount() {
                colorsCount.textContent = `${productColors.length}/${maxVariations}`;
                addColorBtn.disabled = productColors.length >= maxVariations;
            }
            
            function renderColors() {
                if (productColors.length === 0) {
                    colorsList.innerHTML = '<div class="no-variation">Belum ada warna produk</div>';
                } else {
                    colorsList.innerHTML = '';
                    
                    productColors.forEach((color, index) => {
                        const colorItem = document.createElement('div');
                        colorItem.className = 'variation-item';
                        colorItem.innerHTML = `
                            <div class="variation-color" style="background-color: ${color.hex}"></div>
                            <div class="variation-name">${color.name}</div>
                            <button class="variation-remove" data-index="${index}">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        
                        colorsList.appendChild(colorItem);
                    });
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('#colors-list .variation-remove').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const index = parseInt(this.getAttribute('data-index'));
                            productColors.splice(index, 1);
                            renderColors();
                            updateColorsCount();
                        });
                    });
                }
            }
            
            function showColorForm() {
                colorForm.classList.add('active');
                colorInput.value = '#000000';
                colorPicker.style.backgroundColor = '#000000';
                colorName.value = '';
            }
            
            function hideColorForm() {
                colorForm.classList.remove('active');
            }
            
            function saveColor() {
                const hex = colorInput.value;
                const name = colorName.value.trim();
                
                if (!name) {
                    showToast('Harap masukkan nama warna', 'error');
                    return;
                }
                
                if (productColors.length >= maxVariations) {
                    showToast(`Maksimal ${maxVariations} warna produk`, 'error');
                    return;
                }
                
                productColors.push({
                    hex: hex,
                    name: name
                });
                
                renderColors();
                updateColorsCount();
                hideColorForm();
                showToast('Warna produk berhasil ditambahkan', 'success');
            }
            
            // Model variation functions
            function updateModelsCount() {
                modelsCount.textContent = `${productModels.length}/${maxVariations}`;
                addModelBtn.disabled = productModels.length >= maxVariations;
            }
            
            function renderModels() {
                if (productModels.length === 0) {
                    modelsList.innerHTML = '<div class="no-variation">Belum ada model produk</div>';
                } else {
                    modelsList.innerHTML = '';
                    
                    productModels.forEach((model, index) => {
                        const modelItem = document.createElement('div');
                        modelItem.className = 'variation-item';
                        modelItem.innerHTML = `
                            <div class="variation-name">${model}</div>
                            <button class="variation-remove" data-index="${index}">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        
                        modelsList.appendChild(modelItem);
                    });
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('#models-list .variation-remove').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const index = parseInt(this.getAttribute('data-index'));
                            productModels.splice(index, 1);
                            renderModels();
                            updateModelsCount();
                        });
                    });
                }
            }
            
            function showModelForm() {
                modelForm.classList.add('active');
                modelName.value = '';
            }
            
            function hideModelForm() {
                modelForm.classList.remove('active');
            }
            
            function saveModel() {
                const name = modelName.value.trim();
                
                if (!name) {
                    showToast('Harap masukkan nama model', 'error');
                    return;
                }
                
                if (productModels.length >= maxVariations) {
                    showToast(`Maksimal ${maxVariations} model produk`, 'error');
                    return;
                }
                
                productModels.push(name);
                
                renderModels();
                updateModelsCount();
                hideModelForm();
                showToast('Model produk berhasil ditambahkan', 'success');
            }
            
            // Size variation functions
            function updateSizesCount() {
                sizesCount.textContent = `${productSizes.length}/${maxVariations}`;
                addSizeBtn.disabled = productSizes.length >= maxVariations;
            }
            
            function renderSizes() {
                if (productSizes.length === 0) {
                    sizesList.innerHTML = '<div class="no-variation">Belum ada ukuran produk</div>';
                } else {
                    sizesList.innerHTML = '';
                    
                    productSizes.forEach((size, index) => {
                        const sizeItem = document.createElement('div');
                        sizeItem.className = 'variation-item';
                        sizeItem.innerHTML = `
                            <div class="variation-name">${size}</div>
                            <button class="variation-remove" data-index="${index}">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                        
                        sizesList.appendChild(sizeItem);
                    });
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('#sizes-list .variation-remove').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const index = parseInt(this.getAttribute('data-index'));
                            productSizes.splice(index, 1);
                            renderSizes();
                            updateSizesCount();
                        });
                    });
                }
            }
            
            function showSizeForm() {
                sizeForm.classList.add('active');
                sizeName.value = '';
            }
            
            function hideSizeForm() {
                sizeForm.classList.remove('active');
            }
            
            function saveSize() {
                const name = sizeName.value.trim();
                
                if (!name) {
                    showToast('Harap masukkan nama ukuran', 'error');
                    return;
                }
                
                if (productSizes.length >= maxVariations) {
                    showToast(`Maksimal ${maxVariations} ukuran produk`, 'error');
                    return;
                }
                
                productSizes.push(name);
                
                renderSizes();
                updateSizesCount();
                hideSizeForm();
                showToast('Ukuran produk berhasil ditambahkan', 'success');
            }
            
            // Color picker functionality
            colorInput.addEventListener('input', function() {
                colorPicker.style.backgroundColor = this.value;
            });
            
            // Color variation event listeners
            addColorBtn.addEventListener('click', showColorForm);
            cancelColorBtn.addEventListener('click', hideColorForm);
            saveColorBtn.addEventListener('click', saveColor);
            
            // Model variation event listeners
            addModelBtn.addEventListener('click', showModelForm);
            cancelModelBtn.addEventListener('click', hideModelForm);
            saveModelBtn.addEventListener('click', saveModel);
            
            // Size variation event listeners
            addSizeBtn.addEventListener('click', showSizeForm);
            cancelSizeBtn.addEventListener('click', hideSizeForm);
            saveSizeBtn.addEventListener('click', saveSize);
            
            // Initialize variations
            renderColors();
            updateColorsCount();
            renderModels();
            updateModelsCount();
            renderSizes();
            updateSizesCount();
            
            // Offline sales functions
            function renderProductList() {
                const searchTerm = productSearch.value.toLowerCase();
                const categoryValue = categoryFilter.value;
                
                // Filter products based on search term and category
                const filteredProducts = sampleProducts.filter(product => {
                    const matchesSearch = product.name.toLowerCase().includes(searchTerm);
                    const matchesCategory = !categoryValue || product.category === categoryValue;
                    return matchesSearch && matchesCategory;
                });
                
                // Clear product list
                productList.innerHTML = '';
                
                if (filteredProducts.length === 0) {
                    productList.innerHTML = '<div class="no-variation">Tidak ada produk yang ditemukan</div>';
                    return;
                }
                
                // Render product items
                filteredProducts.forEach(product => {
                    const productItem = document.createElement('div');
                    productItem.className = 'product-item';
                    productItem.dataset.productId = product.id;
                    
                    productItem.innerHTML = `
                        <img src="${product.image}" alt="${product.name}" class="product-item-image">
                        <div class="product-item-info">
                            <div class="product-item-name">${product.name}</div>
                            <div class="product-item-category">${product.category}</div>
                            <div class="product-item-price">Rp ${product.price.toLocaleString('id-ID')}</div>
                        </div>
                    `;
                    
                    productItem.addEventListener('click', function() {
                        selectProduct(product);
                    });
                    
                    productList.appendChild(productItem);
                });
            }
            
            function selectProduct(product) {
                currentSelectedProduct = product;
                
                // Update selected product display
                selectedProductImage.src = product.image;
                selectedProductName.textContent = product.name;
                selectedProductCategory.textContent = product.category;
                selectedProductPrice.textContent = `Rp ${product.price.toLocaleString('id-ID')}`;
                
                // Populate variation options
                populateVariationOptions(product);
                
                // Show selected product section
                selectedProduct.style.display = 'block';
                
                // Update total price
                updateTotalPrice();
                
                // Highlight selected product in list
                document.querySelectorAll('.product-item').forEach(item => {
                    item.classList.remove('selected');
                });
                document.querySelector(`.product-item[data-product-id="${product.id}"]`).classList.add('selected');
            }
            
            function populateVariationOptions(product) {
                // Clear existing options
                selectedModel.innerHTML = '';
                selectedColor.innerHTML = '';
                selectedSize.innerHTML = '';
                
                // Populate model options
                if (product.models && product.models.length > 0) {
                    product.models.forEach(model => {
                        const option = document.createElement('option');
                        option.value = model;
                        option.textContent = model;
                        selectedModel.appendChild(option);
                    });
                } else {
                    const option = document.createElement('option');
                    option.value = '-';
                    option.textContent = '-';
                    selectedModel.appendChild(option);
                }
                
                // Populate color options
                if (product.colors && product.colors.length > 0) {
                    product.colors.forEach(color => {
                        const option = document.createElement('option');
                        option.value = color.hex;
                        option.textContent = color.name;
                        selectedColor.appendChild(option);
                    });
                } else {
                    const option = document.createElement('option');
                    option.value = '-';
                    option.textContent = '-';
                    selectedColor.appendChild(option);
                }
                
                // Populate size options
                if (product.sizes && product.sizes.length > 0) {
                    product.sizes.forEach(size => {
                        const option = document.createElement('option');
                        option.value = size;
                        option.textContent = size;
                        selectedSize.appendChild(option);
                    });
                } else {
                    const option = document.createElement('option');
                    option.value = '-';
                    option.textContent = '-';
                    selectedSize.appendChild(option);
                }
                
                // Add event listeners to update total price when variations change
                selectedModel.addEventListener('change', updateTotalPrice);
                selectedColor.addEventListener('change', updateTotalPrice);
                selectedSize.addEventListener('change', updateTotalPrice);
                selectedQuantity.addEventListener('input', updateTotalPrice);
            }
            
            function updateTotalPrice() {
                if (!currentSelectedProduct) return;
                
                const quantity = parseInt(selectedQuantity.value) || 1;
                const price = currentSelectedProduct.price;
                const total = price * quantity;
                
                totalPrice.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            }
            
            function completeOfflineSale() {
                if (!currentSelectedProduct) {
                    showToast('Harap pilih produk terlebih dahulu', 'error');
                    return;
                }
                
                const model = selectedModel.value;
                const color = selectedColor.value;
                const size = selectedSize.value;
                const quantity = parseInt(selectedQuantity.value) || 1;
                const total = currentSelectedProduct.price * quantity;
                
                // Get color name
                let colorName = color;
                if (currentSelectedProduct.colors) {
                    const colorObj = currentSelectedProduct.colors.find(c => c.hex === color);
                    if (colorObj) {
                        colorName = colorObj.name;
                    }
                }
                
                // In a real application, this would send the data to the server
                console.log('Offline sale data:', {
                    product: currentSelectedProduct.name,
                    category: currentSelectedProduct.category,
                    model: model,
                    color: colorName,
                    size: size,
                    quantity: quantity,
                    total: total
                });
                
                // Show success message
                showToast('Penjualan offline berhasil dicatat', 'success');
                
                // Reset form
                resetOfflineSalesForm();
            }
            
            function resetOfflineSalesForm() {
                // Clear selected product
                currentSelectedProduct = null;
                selectedProduct.style.display = 'none';
                
                // Clear search and filter
                productSearch.value = '';
                categoryFilter.value = '';
                
                // Re-render product list
                renderProductList();
            }
            
            // Offline sales event listeners
            productSearch.addEventListener('input', renderProductList);
            categoryFilter.addEventListener('change', renderProductList);
            changeProduct.addEventListener('click', function() {
                selectedProduct.style.display = 'none';
                currentSelectedProduct = null;
            });
            completeSale.addEventListener('click', completeOfflineSale);
            
            // Sales History Filter and Pagination
            const filterControls = document.querySelectorAll('.filter-control');
            const salesHistoryBody = document.getElementById('sales-history-body');
            const paginationInfo = document.getElementById('pagination-info');
            const pagination = document.getElementById('pagination');
            
            // Pagination variables
            let currentPage = 1;
            const itemsPerPage = 10;
            let currentPeriod = 'today';
            
            // Generate more sample data for all periods
            function generateSalesData() {
                const customers = [
                    'John Doe', 'Jane Smith', 'Robert Johnson', 'Emily Davis', 'Michael Wilson',
                    'Sarah Brown', 'David Miller', 'Lisa Anderson', 'James Taylor', 'Mary Johnson',
                    'William Garcia', 'Patricia Rodriguez', 'Charles Martinez', 'Jennifer Hernandez',
                    'Thomas Lopez', 'Linda Gonzalez', 'Christopher Wilson', 'Elizabeth Anderson',
                    'Daniel Thomas', 'Margaret Taylor', 'Matthew Jackson', 'Susan White',
                    'Anthony Harris', 'Karen Martin', 'Mark Thompson', 'Nancy Moore'
                ];
                
                const products = [
                    'Smartwatch Premium', 'Headphone Wireless', 'Sepatu Sneakers', 'Kamera Digital',
                    'Laptop Gaming', 'Smartphone Android', 'Tablet Pro', 'Mouse Bluetooth',
                    'Keyboard Mechanical', 'Monitor LED', 'Power Bank', 'Speaker Bluetooth'
                ];
                
                const models = [
                    'Premium', 'Pro', 'Sport', 'Gaming', 'Standard', 'Advanced', 'Basic'
                ];
                
                const colors = [
                    { hex: '#000000', name: 'Hitam' },
                    { hex: '#ffffff', name: 'Putih' },
                    { hex: '#ff0000', name: 'Merah' },
                    { hex: '#0000ff', name: 'Biru' },
                    { hex: '#00ff00', name: 'Hijau' }
                ];
                
                const sizes = ['S', 'M', 'L', 'XL', '42mm', '15"', '17"', '-'];
                
                const statuses = ['Selesai', 'Diproses'];
                
                const data = {
                    today: [],
                    week: [],
                    month: [],
                    all: []
                };
                
                // Generate dates for the last 30 days
                const dates = [];
                const today = new Date();
                for (let i = 0; i < 30; i++) {
                    const date = new Date(today);
                    date.setDate(today.getDate() - i);
                    dates.unshift(date);
                }
                
                // Generate 50 transactions
                for (let i = 0; i < 50; i++) {
                    const dateIndex = Math.floor(Math.random() * dates.length);
                    const date = dates[dateIndex];
                    const formattedDate = `${date.getDate()} ${date.toLocaleString('id-ID', { month: 'long' })} ${date.getFullYear()}`;
                    
                    const customer = customers[Math.floor(Math.random() * customers.length)];
                    const product = products[Math.floor(Math.random() * products.length)];
                    const model = models[Math.floor(Math.random() * models.length)];
                    const color = colors[Math.floor(Math.random() * colors.length)];
                    const size = sizes[Math.floor(Math.random() * sizes.length)];
                    const quantity = Math.floor(Math.random() * 3) + 1;
                    const price = Math.floor(Math.random() * 2000000) + 500000;
                    const total = price * quantity;
                    const status = statuses[Math.floor(Math.random() * statuses.length)];
                    
                    // Randomly determine if there's a payment proof
                    const hasProof = Math.random() > 0.3; // 70% chance of having proof
                    
                    const transaction = {
                        date: formattedDate,
                        customer: customer,
                        product: product,
                        model: model,
                        color: color,
                        size: size,
                        quantity: quantity,
                        total: `Rp ${total.toLocaleString('id-ID')}`,
                        status: status,
                        hasProof: hasProof
                    };
                    
                    // Add to appropriate periods
                    data.all.push(transaction);
                    
                    if (dateIndex === dates.length - 1) {
                        data.today.push(transaction);
                    }
                    
                    if (dateIndex >= dates.length - 7) {
                        data.week.push(transaction);
                    }
                    
                    if (dateIndex >= dates.length - 30) {
                        data.month.push(transaction);
                    }
                }
                
                return data;
            }
            
            const salesHistoryData = generateSalesData();
            
            // Function to render sales history table with pagination
            function renderSalesHistory(period, page = 1) {
                const data = salesHistoryData[period];
                currentPage = page;
                currentPeriod = period;
                
                // Calculate pagination
                const totalPages = Math.ceil(data.length / itemsPerPage);
                const startIndex = (page - 1) * itemsPerPage;
                const endIndex = Math.min(startIndex + itemsPerPage, data.length);
                const pageData = data.slice(startIndex, endIndex);
                
                // Clear table
                salesHistoryBody.innerHTML = '';
                
                // Render table rows
                pageData.forEach(sale => {
                    const row = document.createElement('tr');
                    const statusClass = sale.status === 'Selesai' ? 'badge-success' : 'badge-warning';
                    
                    // Generate payment proof HTML
                    let proofHtml = '';
                    if (sale.hasProof) {
                        proofHtml = `<img src="https://images.unsplash.com/photo-1574169208507-84376144848b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Payment Proof" class="payment-proof" onclick="openModal(this.src)">`;
                    } else {
                        proofHtml = `<span class="no-proof">Belum ada</span>`;
                    }
                    
                    // Generate status select
                    let statusOptions = '';
                    const statuses = ['Diproses', 'Dikirim', 'Selesai'];
                    statuses.forEach(status => {
                        const selected = status === sale.status ? 'selected' : '';
                        statusOptions += `<option value="${status.toLowerCase()}" ${selected}>${status}</option>`;
                    });
                    
                    row.innerHTML = `
                        <td>${sale.date}</td>
                        <td>${sale.customer}</td>
                        <td>${sale.product}</td>
                        <td>${sale.model}</td>
                        <td><span class="color-preview" style="background-color: ${sale.color.hex};"></span> ${sale.color.name}</td>
                        <td>${sale.size}</td>
                        <td>${sale.quantity}</td>
                        <td>${sale.total}</td>
                        <td>${proofHtml}</td>
                        <td>
                            <select class="status-select order-status" data-id="${sale.customer}-${sale.product}">
                                ${statusOptions}
                            </select>
                        </td>
                        <td><span class="badge ${statusClass}">${sale.status}</span></td>
                    `;
                    
                    salesHistoryBody.appendChild(row);
                });
                
                // Add event listeners to status selects
                document.querySelectorAll('.order-status').forEach(select => {
                    select.addEventListener('change', function() {
                        const newStatus = this.value;
                        const id = this.getAttribute('data-id');
                        
                        // In a real application, this would send the data to the server
                        console.log(`Updated order status for ${id} to ${newStatus}`);
                        
                        // Show success message
                        showToast(`Status pesanan untuk ${id} telah diperbarui menjadi ${newStatus}`, 'success');
                    });
                });
                
                // Update pagination info
                const startItem = startIndex + 1;
                const endItem = endIndex;
                const totalItems = data.length;
                paginationInfo.textContent = `Menampilkan ${startItem}-${endItem} dari ${totalItems} data`;
                
                // Render pagination
                renderPagination(totalPages, page);
            }
            
            // Function to render pagination
            function renderPagination(totalPages, currentPage) {
                pagination.innerHTML = '';
                
                // Previous button
                const prevBtn = document.createElement('button');
                prevBtn.className = 'pagination-btn';
                prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
                prevBtn.disabled = currentPage === 1;
                prevBtn.addEventListener('click', () => {
                    if (currentPage > 1) {
                        renderSalesHistory(currentPeriod, currentPage - 1);
                    }
                });
                pagination.appendChild(prevBtn);
                
                // Page number buttons
                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
                
                if (endPage - startPage + 1 < maxVisiblePages) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }
                
                if (startPage > 1) {
                    const firstPageBtn = document.createElement('button');
                    firstPageBtn.className = 'pagination-btn';
                    firstPageBtn.textContent = '1';
                    firstPageBtn.addEventListener('click', () => {
                        renderSalesHistory(currentPeriod, 1);
                    });
                    pagination.appendChild(firstPageBtn);
                    
                    if (startPage > 2) {
                        const ellipsis = document.createElement('span');
                        ellipsis.textContent = '...';
                        ellipsis.style.padding = '0 8px';
                        pagination.appendChild(ellipsis);
                    }
                }
                
                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = 'pagination-btn';
                    if (i === currentPage) {
                        pageBtn.classList.add('active');
                    }
                    pageBtn.textContent = i;
                    pageBtn.addEventListener('click', () => {
                        renderSalesHistory(currentPeriod, i);
                    });
                    pagination.appendChild(pageBtn);
                }
                
                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        const ellipsis = document.createElement('span');
                        ellipsis.textContent = '...';
                        ellipsis.style.padding = '0 8px';
                        pagination.appendChild(ellipsis);
                    }
                    
                    const lastPageBtn = document.createElement('button');
                    lastPageBtn.className = 'pagination-btn';
                    lastPageBtn.textContent = totalPages;
                    lastPageBtn.addEventListener('click', () => {
                        renderSalesHistory(currentPeriod, totalPages);
                    });
                    pagination.appendChild(lastPageBtn);
                }
                
                // Next button
                const nextBtn = document.createElement('button');
                nextBtn.className = 'pagination-btn';
                nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.addEventListener('click', () => {
                    if (currentPage < totalPages) {
                        renderSalesHistory(currentPeriod, currentPage + 1);
                    }
                });
                pagination.appendChild(nextBtn);
            }
            
            // Filter control event listeners
            filterControls.forEach(control => {
                control.addEventListener('click', function() {
                    // Update active control
                    filterControls.forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Get period
                    const period = this.getAttribute('data-period');
                    
                    // Render sales history for selected period, reset to page 1
                    renderSalesHistory(period, 1);
                });
            });
            
            // Initialize with today's data
            renderSalesHistory('today', 1);
            
            // Product image upload
            const productImages = document.getElementById('product-images');
            const maxProductImages = 8;
            
            // Function to handle product image upload
            function handleProductImageUpload(e) {
                const file = e.target.files[0];
                const uploadItem = e.target.closest('.image-upload-item');
                
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(event) {
                        uploadItem.classList.add('has-image');
                        uploadItem.innerHTML = `
                            <img src="${event.target.result}" alt="Product Image" class="image-upload-preview">
                            <div class="image-upload-remove">
                                <i class="fas fa-times"></i>
                            </div>
                            <input type="file" class="product-image-input" accept="image/*" style="display: none;">
                        `;
                        
                        // Add event listener to remove button
                        const removeBtn = uploadItem.querySelector('.image-upload-remove');
                        removeBtn.addEventListener('click', function() {
                            uploadItem.classList.remove('has-image');
                            uploadItem.innerHTML = `
                                <input type="file" class="product-image-input" accept="image/*">
                                <div class="image-upload-placeholder">
                                    <i class="fas fa-plus"></i>
                                    <div>Tambah Foto</div>
                                </div>
                            `;
                            
                            // Add event listener to the new input
                            const newInput = uploadItem.querySelector('.product-image-input');
                            newInput.addEventListener('change', handleProductImageUpload);
                            
                            updateImageUploadItems();
                        });
                        
                        updateImageUploadItems();
                    };
                    
                    reader.readAsDataURL(file);
                }
            }
            
            // Add initial image upload item
            function addImageUploadItem() {
                const imageUploadItem = document.createElement('div');
                imageUploadItem.className = 'image-upload-item';
                imageUploadItem.innerHTML = `
                    <input type="file" class="product-image-input" accept="image/*">
                    <div class="image-upload-placeholder">
                        <i class="fas fa-plus"></i>
                        <div>Tambah Foto</div>
                    </div>
                `;
                
                productImages.appendChild(imageUploadItem);
                
                // Add event listener to the new input
                const input = imageUploadItem.querySelector('.product-image-input');
                input.addEventListener('change', handleProductImageUpload);
                
                // Check if we need to add another upload item
                updateImageUploadItems();
            }
            
            function updateImageUploadItems() {
                const uploadItems = productImages.querySelectorAll('.image-upload-item');
                const hasImageItems = productImages.querySelectorAll('.image-upload-item.has-image');
                
                // If we have less than max items and all current items have images, add a new upload item
                if (uploadItems.length < maxProductImages && hasImageItems.length === uploadItems.length) {
                    addImageUploadItem();
                }
                
                // If we have max items, remove the last upload item if it doesn't have an image
                if (uploadItems.length >= maxProductImages) {
                    const lastItem = uploadItems[uploadItems.length - 1];
                    if (!lastItem.classList.contains('has-image')) {
                        lastItem.remove();
                    }
                }
            }
            
            // Add event listeners to initial image upload inputs
            document.querySelectorAll('.product-image-input').forEach(input => {
                input.addEventListener('change', handleProductImageUpload);
            });
            
            // Add product form submission
            const addProductForm = document.getElementById('add-product-form');
            addProductForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const productName = document.getElementById('product-name').value;
                const productCategory = document.getElementById('product-category').value;
                const productPrice = document.getElementById('product-price').value;
                const productStock = document.getElementById('product-stock').value;
                const productDescription = document.getElementById('product-description').value;
                
                // Get uploaded images
                const uploadedImages = productImages.querySelectorAll('.image-upload-item.has-image img');
                const imageUrls = Array.from(uploadedImages).map(img => img.src);
                
                // Validate form
                if (!productName || !productCategory || !productPrice || !productStock) {
                    showToast('Harap lengkapi semua field yang diperlukan', 'error');
                    return;
                }
                
                if (imageUrls.length === 0) {
                    showToast('Harap upload minimal satu foto produk', 'error');
                    return;
                }
                
                if (productColors.length === 0 && productModels.length === 0 && productSizes.length === 0) {
                    showToast('Harap tambahkan minimal satu variasi produk', 'error');
                    return;
                }
                
                // In a real application, this would send the data to the server
                console.log('Product data:', {
                    name: productName,
                    category: productCategory,
                    price: productPrice,
                    stock: productStock,
                    description: productDescription,
                    colors: productColors,
                    models: productModels,
                    sizes: productSizes,
                    images: imageUrls
                });
                
                // Show success message
                showToast('Produk berhasil ditambahkan', 'success');
                
                // Reset form
                addProductForm.reset();
                
                // Reset image uploads
                productImages.innerHTML = '';
                addImageUploadItem();
                
                // Reset variations
                productColors = [];
                productModels = [];
                productSizes = [];
                renderColors();
                updateColorsCount();
                renderModels();
                updateModelsCount();
                renderSizes();
                updateSizesCount();
                
                // Add new row to products table
                const tableBody = document.getElementById('products-table-body');
                const newRow = document.createElement('tr');
                const newRowId = tableBody.children.length + 1;
                
                // Generate variation preview HTML
                let variationPreviewHtml = '';
                if (productColors.length > 0) {
                    variationPreviewHtml = '<div class="variation-preview"><div class="variation-colors">';
                    productColors.forEach(color => {
                        variationPreviewHtml += `<span class="color-dot" style="background-color: ${color.hex}; width: 16px; height: 16px; border-radius: 50%; display: inline-block; margin-right: 4px;"></span>`;
                    });
                    variationPreviewHtml += '</div></div>';
                } else {
                    variationPreviewHtml = '<div class="variation-preview">-</div>';
                }
                
                newRow.innerHTML = `
                    <td>${newRowId}</td>
                    <td>
                        <img src="${imageUrls[0]}" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                    </td>
                    <td>${productName}</td>
                    <td>${productCategory}</td>
                    <td>${variationPreviewHtml}</td>
                    <td>Rp ${parseInt(productPrice).toLocaleString('id-ID')}</td>
                    <td>${productStock}</td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(newRow);
            });
            
            // Poster image upload
            const posterUpload = document.getElementById('poster-upload');
            const posterImageInput = document.getElementById('poster-image');
            
            // Function to handle poster image upload
            function handlePosterImageUpload(e) {
                const file = e.target.files[0];
                
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(event) {
                        posterUpload.classList.add('has-image');
                        posterUpload.innerHTML = `
                            <img src="${event.target.result}" alt="Poster" class="image-upload-preview">
                            <div class="image-upload-remove">
                                <i class="fas fa-times"></i>
                            </div>
                            <input type="file" id="poster-image" accept="image/*" style="display: none;">
                        `;
                        
                        // Add event listener to remove button
                        const removeBtn = posterUpload.querySelector('.image-upload-remove');
                        removeBtn.addEventListener('click', function() {
                            posterUpload.classList.remove('has-image');
                            posterUpload.innerHTML = `
                                <input type="file" id="poster-image" accept="image/*">
                                <div class="image-upload-placeholder">
                                    <i class="fas fa-plus"></i>
                                    <div>Upload Poster</div>
                                </div>
                            `;
                            
                            // Re-add event listener
                            const newInput = document.getElementById('poster-image');
                            newInput.addEventListener('change', handlePosterImageUpload);
                        });
                    };
                    
                    reader.readAsDataURL(file);
                }
            }
            
            posterImageInput.addEventListener('change', handlePosterImageUpload);
            
            // Add poster form submission
            const addPosterForm = document.getElementById('add-poster-form');
            addPosterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const posterTitle = document.getElementById('poster-title').value;
                const posterLink = document.getElementById('poster-link').value;
                
                // Get uploaded image
                const posterImage = posterUpload.querySelector('.image-upload-preview');
                
                // Validate form
                if (!posterTitle) {
                    showToast('Harap masukkan judul poster', 'error');
                    return;
                }
                
                if (!posterImage) {
                    showToast('Harap upload gambar poster', 'error');
                    return;
                }
                
                // In a real application, this would send the data to the server
                console.log('Poster data:', {
                    title: posterTitle,
                    link: posterLink,
                    image: posterImage.src
                });
                
                // Show success message
                showToast('Poster berhasil ditambahkan', 'success');
                
                // Reset form
                addPosterForm.reset();
                
                // Reset poster upload
                posterUpload.classList.remove('has-image');
                posterUpload.innerHTML = `
                    <input type="file" id="poster-image" accept="image/*">
                    <div class="image-upload-placeholder">
                        <i class="fas fa-plus"></i>
                        <div>Upload Poster</div>
                    </div>
                `;
                
                // Re-add event listener
                const newInput = document.getElementById('poster-image');
                newInput.addEventListener('change', handlePosterImageUpload);
                
                // Add new row to posters table
                const tableBody = document.getElementById('posters-table-body');
                const newRow = document.createElement('tr');
                const newRowId = tableBody.children.length + 1;
                
                newRow.innerHTML = `
                    <td>${newRowId}</td>
                    <td>
                        <img src="${posterImage.src}" alt="Poster" style="width: 100px; height: 60px; object-fit: cover; border-radius: 6px;">
                    </td>
                    <td>${posterTitle}</td>
                    <td>${posterLink || '-'}</td>
                    <td><span class="badge badge-success">Aktif</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(newRow);
            });
            
            // Settings form submission
            const settingsForm = document.getElementById('settings-form');
            settingsForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const storeName = document.getElementById('store-name').value;
                const storeEmail = document.getElementById('store-email').value;
                const storePhone = document.getElementById('store-phone').value;
                const storeAddress = document.getElementById('store-address').value;
                
                // In a real application, this would send the data to the server
                console.log('Settings data:', {
                    name: storeName,
                    email: storeEmail,
                    phone: storePhone,
                    address: storeAddress
                });
                
                // Show success message
                showToast('Pengaturan berhasil disimpan', 'success');
            });
            
            // Order status change handlers
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('payment-status')) {
                    const orderId = e.target.closest('tr').querySelector('td:first-child').textContent;
                    const newStatus = e.target.value;
                    
                    // In a real application, this would send the data to the server
                    console.log(`Updated payment status for order ${orderId} to ${newStatus}`);
                    
                    // Show success message
                    showToast(`Status pembayaran untuk pesanan ${orderId} telah diperbarui menjadi ${newStatus}`, 'success');
                }
                
                if (e.target.classList.contains('order-status')) {
                    const orderId = e.target.closest('tr').querySelector('td:first-child').textContent;
                    const newStatus = e.target.value;
                    
                    // In a real application, this would send the data to the server
                    console.log(`Updated order status for order ${orderId} to ${newStatus}`);
                    
                    // Show success message
                    showToast(`Status pesanan ${orderId} telah diperbarui menjadi ${newStatus}`, 'success');
                }
            });
            
            // Refresh buttons
            document.getElementById('refresh-products').addEventListener('click', function() {
                showToast('Daftar produk diperbarui', 'info');
            });
            
            document.getElementById('refresh-posters').addEventListener('click', function() {
                showToast('Daftar poster diperbarui', 'info');
            });
            
            document.getElementById('refresh-orders').addEventListener('click', function() {
                showToast('Daftar pesanan diperbarui', 'info');
            });
            
            document.getElementById('refresh-users').addEventListener('click', function() {
                showToast('Daftar pengguna diperbarui', 'info');
            });
        });