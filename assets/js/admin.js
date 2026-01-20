document.addEventListener('DOMContentLoaded', function() {
    // Initialize admin panel
    initAdmin();
});

function initAdmin() {
    // Load current data
    updateDataTables();
    
    // Set up event listeners
    setupEventListeners();
    
    // Handle form submissions
    setupForms();
}

function updateDataTables() {
    updateImamsTable();
    updateChildrenTable();
    updateMarriagesTable();
}

function updateImamsTable() {
    const tableBody = document.querySelector('#imams-table tbody');
    if (!tableBody) return;
    
    const imams = SICIU.imams.getAll();
    tableBody.innerHTML = '';
    
    imams.forEach(imam => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${imam.name}</td>
            <td>${imam.village}</td>
            <td>${imam.mosque || 'N/A'}</td>
            <td>${imam.phone || 'N/A'}</td>
            <td>
                <button class="edit-btn" data-id="${imam.id}" data-type="imam">Edit</button>
                <button class="delete-btn" data-id="${imam.id}" data-type="imam">Delete</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

function updateChildrenTable() {
    const tableBody = document.querySelector('#children-table tbody');
    if (!tableBody) return;
    
    const children = SICIU.children.getAll();
    tableBody.innerHTML = '';
    
    children.forEach(child => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${child.name}</td>
            <td>${child.village}</td>
            <td>${child.age}</td>
            <td>${child.guardian}</td>
            <td>${child.school || 'N/A'}</td>
            <td>
                <button class="edit-btn" data-id="${child.id}" data-type="child">Edit</button>
                <button class="delete-btn" data-id="${child.id}" data-type="child">Delete</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

function updateMarriagesTable() {
    const tableBody = document.querySelector('#marriages-table tbody');
    if (!tableBody) return;
    
    const marriages = SICIU.marriages.getAll();
    tableBody.innerHTML = '';
    
    marriages.forEach(marriage => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${marriage.groom}</td>
            <td>${marriage.bride}</td>
            <td>${marriage.village}</td>
            <td>${formatDate(marriage.date)}</td>
            <td>${marriage.officiatingImam || 'N/A'}</td>
            <td>
                <button class="edit-btn" data-id="${marriage.id}" data-type="marriage">Edit</button>
                <button class="delete-btn" data-id="${marriage.id}" data-type="marriage">Delete</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

function setupEventListeners() {
    // Delete buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-btn')) {
            const id = e.target.dataset.id;
            const type = e.target.dataset.type;
            
            if (confirm('Are you sure you want to delete this record?')) {
                let success = false;
                if (type === 'imam') {
                    success = SICIU.imams.delete(id);
                } else if (type === 'child') {
                    success = SICIU.children.delete(id);
                } else if (type === 'marriage') {
                    success = SICIU.marriages.delete(id);
                }
                
                if (success) {
                    updateDataTables();
                    alert('Record deleted successfully');
                }
            }
        }
        
        // Edit buttons
        if (e.target.classList.contains('edit-btn')) {
            const id = e.target.dataset.id;
            const type = e.target.dataset.type;
            editRecord(id, type);
        }
    });
    
    // Village filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const village = this.dataset.village;
            filterByVillage(village);
        });
    });
}

function setupForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmit(this);
        });
    });
}

function handleFormSubmit(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    const type = form.dataset.type;
    
    let result;
    if (type === 'imam') {
        result = SICIU.imams.add(data);
    } else if (type === 'child') {
        result = SICIU.children.add(data);
    } else if (type === 'marriage') {
        result = SICIU.marriages.add(data);
    }
    
    if (result) {
        alert('Record added successfully');
        form.reset();
        updateDataTables();
    }
}

function editRecord(id, type) {
    // This is a simplified edit function
    // In a real app, you'd populate a form with the existing data
    alert(`Edit ${type} with ID: ${id}\n\nThis would open an edit form in a real implementation.`);
}

function filterByVillage(village) {
    // Update tables based on village filter
    // This would filter each table based on the selected village
    console.log(`Filtering by village: ${village}`);
    // Implementation would filter and re-render tables
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString();
}