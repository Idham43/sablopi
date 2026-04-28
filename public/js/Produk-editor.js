// File: public/js/produk-editor.js

document.addEventListener('DOMContentLoaded', function () {
    
    // ===================================
    // KONFIGURASI & DATA UTAMA
    // ===================================
    // CATATAN: 'productData' dan 'keranjangUrl' sekarang diambil dari file Blade,
    // jadi kita tidak mendefinisikannya lagi di sini.

    const baseDesignFee = 7000;
    const incrementalDesignFee = 4000;
    const areaPerStep = 25000;

    const colorList = ['#000000', '#FFFFFF', '#e74c3c', '#3498db', '#2ecc71', '#f1c40f', '#9b59b6'];
    let currentProduct = null;
    let currentView = 'front';
    let selectedElement = null;
    let textColor = colorList[0];
    let cart = JSON.parse(localStorage.getItem('shoppingCart')) || [];
    let designState = { front: '', back: '' };

    const allSections = document.querySelectorAll('section');
    const backToSelectBtn = document.getElementById('backToSelectBtn');
    const deleteElementBtn = document.getElementById('deleteElementBtn');
    const designCanvas = document.getElementById('designCanvas');
    const productImage = document.getElementById('productImage');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const uploadBtnTrigger = document.getElementById('uploadBtnTrigger');
    const textBtnTrigger = document.getElementById('textBtnTrigger');
    const allModals = document.querySelectorAll('.modal-overlay');
    const closeModalBtns = document.querySelectorAll('.close-modal-btn');

    function initialize() {
        populateTools();
        showSection('productSelectionSection');
        backToSelectBtn.addEventListener('click', () => showSection('productSelectionSection'));
        deleteElementBtn.addEventListener('click', deleteSelectedElement);
        document.getElementById('imageUpload').addEventListener('change', handleImageUpload);
        document.getElementById('addTextBtn').addEventListener('click', addText);
        addToCartBtn.addEventListener('click', handleAddToCart);
        document.getElementById('productColorOptions').addEventListener('click', e => {
            if (e.target.classList.contains('color-option')) {
                document.querySelectorAll('#productColorOptions .color-option').forEach(el => el.classList.remove('active'));
                e.target.classList.add('active');
            }
        });
        uploadBtnTrigger.addEventListener('click', () => openModal('uploadModal'));
        textBtnTrigger.addEventListener('click', () => openModal('textModal'));
        closeModalBtns.forEach(btn => btn.addEventListener('click', () => closeModal(btn.dataset.modalId)));
        allModals.forEach(modal => modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal.id);
        }));
        setupViewSwitching();
        setupGlobalEventListeners();
    }

    window.showSection = function(sectionId) {
        allSections.forEach(section => section.classList.remove('active'));
        const activeSection = document.getElementById(sectionId);
        if(activeSection) activeSection.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function openModal(modalId) { document.getElementById(modalId).classList.add('active'); }
    function closeModal(modalId) { document.getElementById(modalId).classList.remove('active'); }

    window.pilihProduk = function(jenisProduk, clickedElement) {
        currentProduct = { id: jenisProduk, ...productData[jenisProduk] };
        if (!currentProduct) return;
        document.querySelectorAll('.produk-item').forEach(item => item.classList.remove('selected'));
        clickedElement.classList.add('selected');
        document.getElementById('productTitle').textContent = currentProduct.name;
        document.getElementById('productDescription').textContent = currentProduct.description;
        resetEditor(); 
        updateDynamicPrice(); 
        showSection('designEditor');
    }
    
   async function handleAddToCart() {
    if (designCanvas.children.length === 0 && designState.front.trim() === '' && designState.back.trim() === '') {
        alert('Desain masih kosong! Silakan tambahkan gambar atau teks.');
        return;
    }
    const selectedSize = document.getElementById('productSizeSelect').value;
    const selectedColorEl = document.querySelector('#productColorOptions .color-option.active');
    const selectedColor = selectedColorEl ? selectedColorEl.title : 'Putih';
    
    saveCurrentDesignState();
    
    const frontPreview = await generateDesignPreview('front');
    const backPreview = await generateDesignPreview('back');

    const cartItem = {
        id: Date.now(),
        productId: currentProduct.id,
        name: currentProduct.name,
        price: currentProduct.finalPrice || currentProduct.price,
        quantity: 1,
        size: selectedSize,
        color: selectedColor,
        design: { front: frontPreview, back: backPreview }
    };
    
    cart.push(cartItem);
    saveCartToLocalStorage();
    alert('Produk berhasil ditambahkan ke keranjang!');

    // Mengarahkan pengguna ke halaman keranjang menggunakan URL dari Blade
    window.location.href = keranjangUrl;
}

    function resetEditor(){
        currentView = 'front';
        productImage.src = currentProduct.images.front;
        designCanvas.innerHTML = '';
        designState = { front: '', back: '' };
        selectElement(null);
        document.querySelectorAll('.view-tab').forEach(t => t.classList.remove('active'));
        document.querySelector('.view-tab[data-view="front"]').classList.add('active');
    }
    
    function populateTools() {
        const colorContainer = document.getElementById('textColorOptions');
        colorContainer.innerHTML = colorList.map((c, index) =>
            `<div class="color-option ${index === 0 ? 'selected' : ''}" style="background: ${c}; ${c==='#FFFFFF' ? 'border: 1px solid #ccc' : ''}" data-color="${c}"></div>`
        ).join('');
        colorContainer.addEventListener('click', e => {
            if (e.target.classList.contains('color-option')) {
                colorContainer.querySelector('.selected').classList.remove('selected');
                e.target.classList.add('selected');
                textColor = e.target.dataset.color;
            }
        });
    }

    function saveCurrentDesignState() { designState[currentView] = designCanvas.innerHTML; }

    function switchView(view) {
        if (!currentProduct || currentView === view) return;
        saveCurrentDesignState();
        currentView = view;
        productImage.src = currentProduct.images[view];
        designCanvas.innerHTML = designState[view] || '';
        designCanvas.querySelectorAll('.design-element').forEach(el => {
            makeDraggable(el);
            addResizeHandles(el);
        });
        document.querySelectorAll('.view-tab').forEach(t => t.classList.toggle('active', t.dataset.view === view));
    }
    
   async function generateDesignPreview(view) {
        if (!designState[view] && designCanvas.innerHTML.trim() === '' && currentView !== view) {
            return productData[currentProduct.id].images[view];
        }
        const productDisplay = document.getElementById('productDisplay');
        const originalCanvasContent = designCanvas.innerHTML;
        const originalProductImage = productImage.src;
        productImage.src = productData[currentProduct.id].images[view];
        designCanvas.innerHTML = designState[view] || (view === currentView ? originalCanvasContent : '');
        const currentlySelected = designCanvas.querySelector('.selected');
        if (currentlySelected) currentlySelected.classList.remove('selected');
        let dataUrl = productData[currentProduct.id].images[view];
        try {
            const canvas = await html2canvas(productDisplay, { useCORS: true, backgroundColor: null, scale: 1 });
            dataUrl = canvas.toDataURL('image/png');
        } catch (error) { console.error('Gagal membuat pratinjau:', error); }
        productImage.src = originalProductImage;
        designCanvas.innerHTML = originalCanvasContent;
        if (currentlySelected) currentlySelected.classList.add('selected');
        designCanvas.querySelectorAll('.design-element').forEach(el => { makeDraggable(el); addResizeHandles(el); });
        return dataUrl;
    }

    function saveCartToLocalStorage() { localStorage.setItem('shoppingCart', JSON.stringify(cart)); }
    function formatCurrency(amount) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount); }
    
    function calculateAreaFromHTML(htmlString) {
        if (!htmlString || htmlString.trim() === '') return 0;
        const tempDiv = document.createElement('div');
        tempDiv.style.position = 'absolute'; tempDiv.style.visibility = 'hidden';
        document.body.appendChild(tempDiv);
        tempDiv.innerHTML = htmlString;
        let totalArea = 0;
        tempDiv.querySelectorAll('.design-element').forEach(el => {
            const width = parseFloat(el.style.width) || 0;
            const height = parseFloat(el.style.height) || 0;
            totalArea += width * height;
        });
        document.body.removeChild(tempDiv);
        return totalArea;
    }

    function updateDynamicPrice() {
        if (!currentProduct) return;
        saveCurrentDesignState();
        let designCost = 0;
        const frontArea = calculateAreaFromHTML(designState.front);
        const backArea = calculateAreaFromHTML(designState.back);
        const grandTotalDesignArea = frontArea + backArea;
        if (grandTotalDesignArea > 0) {
            designCost = baseDesignFee; 
            const numberOfSteps = Math.floor(grandTotalDesignArea / areaPerStep);
            const incrementalCost = numberOfSteps * incrementalDesignFee;
            designCost += incrementalCost;
        }
        const finalPrice = currentProduct.price + designCost;
        document.getElementById('productPrice').textContent = formatCurrency(finalPrice);
        currentProduct.finalPrice = finalPrice; 
    }

    function setupViewSwitching(){
        document.querySelectorAll('.view-tab').forEach(tab => tab.addEventListener('click', function () {
            switchView(this.dataset.view);
        }));
    }
    
    function handleImageUpload(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(re) {
            addImageToCanvas(re.target.result);
        };
        reader.readAsDataURL(file);
        closeModal('uploadModal');
        e.target.value = '';
    }
    
    function addImageToCanvas(src) {
        const element = createDesignElement('image');
        element.style.backgroundImage = `url(${src})`;
        element.style.backgroundSize = '100% 100%'; 
        element.style.backgroundRepeat = 'no-repeat';
        element.style.backgroundPosition = 'center';
        element.style.width = '120px';
        element.style.height = '120px';
        designCanvas.appendChild(element);
        selectElement(element);
        updateDynamicPrice();
    }
    
    function addText() {
        const textInput = document.getElementById('textInput');
        const fontFamilySelect = document.getElementById('fontFamilySelect');
        const text = textInput.value.trim();
        if (!text) return alert('Masukkan teks terlebih dahulu!');
        
        const element = createDesignElement('text');
        
        const tempCanvas = document.createElement('canvas');
        const tempContext = tempCanvas.getContext('2d');
        tempContext.font = `32px ${fontFamilySelect.value}`;
        const textMetrics = tempContext.measureText(text);
        const textWidth = textMetrics.width;
        const textHeight = 32;

        const paddingHorizontal = textWidth * 0.2;
        const paddingVertical = textHeight * 0.5;
        const viewBoxWidth = textWidth + 2 * paddingHorizontal;
        const viewBoxHeight = textHeight + 2 * paddingVertical;

        element.style.width = `${viewBoxWidth * 0.8}px`;
        element.style.height = `${viewBoxHeight * 0.8}px`;

        const svgNS = "http://www.w3.org/2000/svg";
        const svg = document.createElementNS(svgNS, "svg");
        svg.setAttribute('width', '100%');
        svg.setAttribute('height', '100%');
        svg.setAttribute('viewBox', `0 0 ${viewBoxWidth} ${viewBoxHeight}`);
        svg.setAttribute('preserveAspectRatio', 'none');

        const textNode = document.createElementNS(svgNS, 'text');
        textNode.setAttribute('x', viewBoxWidth / 2);
        textNode.setAttribute('y', viewBoxHeight / 2);
        textNode.setAttribute('dominant-baseline', 'middle');
        textNode.setAttribute('text-anchor', 'middle');
        textNode.setAttribute('fill', textColor);
        textNode.setAttribute('font-family', fontFamilySelect.value);
        textNode.setAttribute('font-size', textHeight);
        textNode.textContent = text;
        
        svg.appendChild(textNode);
        element.appendChild(svg);
        designCanvas.appendChild(element);
        selectElement(element);
        textInput.value = '';
        updateDynamicPrice();
        closeModal('textModal');
    }

    function createDesignElement(type) {
        const element = document.createElement('div');
        element.className = 'design-element';
        element.dataset.type = type;
        element.style.left = '50px';
        element.style.top = '50px';
        makeDraggable(element);
        addResizeHandles(element);
        element.addEventListener('click', (e) => {
            e.stopPropagation();
            selectElement(element);
        });
        return element;
    }

    function deleteSelectedElement() {
        if (!selectedElement) return;
        if (confirm('Anda yakin ingin menghapus elemen ini?')) {
            selectedElement.remove();
            selectElement(null);
            updateDynamicPrice();
        }
    }

    function selectElement(element) {
        document.querySelectorAll('.design-element.selected').forEach(el => el.classList.remove('selected'));
        if (element) {
            element.classList.add('selected');
            deleteElementBtn.style.display = 'block';
        } else {
            deleteElementBtn.style.display = 'none';
        }
        selectedElement = element;
    }

    function setupGlobalEventListeners() {
        document.addEventListener('keydown', e => { if (e.key === 'Delete' && selectedElement) deleteSelectedElement(); });
        document.addEventListener('click', e => {
            if (!e.target.closest('.design-element') && !e.target.closest('.control-buttons') && !e.target.closest('.modal-content')) {
                selectElement(null);
            }
        });
    }

    function makeDraggable(element) {
        element.addEventListener('mousedown', function (e) {
            if (e.target.classList.contains('resize-handle') || e.target.classList.contains('rotate-handle')) return;
            e.preventDefault();
            selectElement(element);
            let startX = e.clientX, startY = e.clientY;
            let initialX = element.offsetLeft, initialY = element.offsetTop;
            document.onmousemove = function(me) {
                let newX = initialX + (me.clientX - startX);
                let newY = initialY + (me.clientY - startY);
                newX = Math.max(0, Math.min(designCanvas.clientWidth - element.offsetWidth, newX));
                newY = Math.max(0, Math.min(designCanvas.clientHeight - element.offsetHeight, newY));
                element.style.left = newX + 'px';
                element.style.top = newY + 'px';
            }
            document.onmouseup = () => {
                document.onmousemove = null;
                document.onmouseup = null;
                updateDynamicPrice(); // Update price after dragging
            };
        });
    }
    
    function addResizeHandles(element) {
        element.querySelectorAll('.resize-handle, .rotate-handle').forEach(h => h.remove());
        const handles = ['nw', 'ne', 'sw', 'se']; // Only corners for proportional resize
        handles.forEach(dir => {
            const handle = document.createElement('div');
            handle.className = `resize-handle ${dir}`;
            element.appendChild(handle);
            handle.addEventListener('mousedown', e => initResize(e, element, dir));
        });
        const rotateHandle = document.createElement('div');
        rotateHandle.className = 'rotate-handle';
        element.appendChild(rotateHandle);
        rotateHandle.addEventListener('mousedown', e => initRotate(e, element));
    }
    
    function initResize(e, element, dir) {
        e.preventDefault();
        e.stopPropagation();
        const startX = e.clientX;
        const startY = e.clientY;
        const startWidth = element.offsetWidth;
        const startHeight = element.offsetHeight;
        const startLeft = element.offsetLeft;
        const startTop = element.offsetTop;
        const aspectRatio = startWidth / startHeight;

        document.onmousemove = function(me) {
            let newWidth, newHeight, newLeft = startLeft, newTop = startTop;
            const dx = me.clientX - startX;
            const dy = me.clientY - startY;

            if (dir.includes('e')) {
                newWidth = startWidth + dx;
            } else { // dir includes 'w'
                newWidth = startWidth - dx;
            }
            
            // Maintain aspect ratio
            newHeight = newWidth / aspectRatio;

            if (dir.includes('w')) {
                newLeft = startLeft + (startWidth - newWidth);
            }
            if (dir.includes('n')) {
                 newTop = startTop + (startHeight - newHeight);
            }

            // Boundary checks
            if (newWidth > 20 && newHeight > 20) {
                 element.style.width = newWidth + 'px';
                 element.style.height = newHeight + 'px';
                 element.style.left = newLeft + 'px';
                 element.style.top = newTop + 'px';
            }
        };
        document.onmouseup = () => {
            document.onmousemove = null;
            document.onmouseup = null;
            updateDynamicPrice(); // Update price after resizing
        };
    }

    function initRotate(e, element) {
        e.preventDefault();
        e.stopPropagation();
        const rect = element.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        const currentTransform = window.getComputedStyle(element).transform;
        let initialAngle = 0;
        if (currentTransform !== 'none') {
            const matrix = currentTransform.match(/^matrix\((.+)\)$/);
            if (matrix) {
                const values = matrix[1].split(', ').map(parseFloat);
                initialAngle = Math.round(Math.atan2(values[1], values[0]) * (180 / Math.PI));
            }
        }
        const startAngle = Math.atan2(e.clientY - centerY, e.clientX - centerX) * (180 / Math.PI);
        document.onmousemove = function(me) {
            const currentMouseAngle = Math.atan2(me.clientY - centerY, me.clientX - centerX) * (180 / Math.PI);
            const newAngle = initialAngle + (currentMouseAngle - startAngle);
            element.style.transform = `rotate(${newAngle}deg)`;
        }
        document.onmouseup = () => { document.onmousemove = document.onmouseup = null; }
    }

    // Jalankan fungsi inisialisasi
    initialize();
});