// Sample data storage (in a real app, use localStorage or a backend)
let imams = JSON.parse(localStorage.getItem('siciusite_imams')) || [];
let children = JSON.parse(localStorage.getItem('siciusite_children')) || [];
let marriages = JSON.parse(localStorage.getItem('siciusite_marriages')) || [];

const villages = ['Okpekpe', 'Uluoke', 'Anegbette', 'Udochi'];

// Save data to localStorage
function saveData() {
    localStorage.setItem('siciusite_imams', JSON.stringify(imams));
    localStorage.setItem('siciusite_children', JSON.stringify(children));
    localStorage.setItem('siciusite_marriages', JSON.stringify(marriages));
}

// CRUD Operations for Imams
function addImam(data) {
    data.id = Date.now().toString();
    imams.push(data);
    saveData();
    return data.id;
}

function updateImam(id, data) {
    const index = imams.findIndex(i => i.id === id);
    if (index !== -1) {
        imams[index] = { ...imams[index], ...data };
        saveData();
        return true;
    }
    return false;
}

function deleteImam(id) {
    const index = imams.findIndex(i => i.id === id);
    if (index !== -1) {
        imams.splice(index, 1);
        saveData();
        return true;
    }
    return false;
}

function getImamsByVillage(village) {
    if (village === 'All') return imams;
    return imams.filter(imam => imam.village === village);
}

// CRUD Operations for Children
function addChild(data) {
    data.id = Date.now().toString();
    children.push(data);
    saveData();
    return data.id;
}

function updateChild(id, data) {
    const index = children.findIndex(c => c.id === id);
    if (index !== -1) {
        children[index] = { ...children[index], ...data };
        saveData();
        return true;
    }
    return false;
}

function deleteChild(id) {
    const index = children.findIndex(c => c.id === id);
    if (index !== -1) {
        children.splice(index, 1);
        saveData();
        return true;
    }
    return false;
}

// CRUD Operations for Marriages
function addMarriage(data) {
    data.id = Date.now().toString();
    marriages.push(data);
    saveData();
    return data.id;
}

function updateMarriage(id, data) {
    const index = marriages.findIndex(m => m.id === id);
    if (index !== -1) {
        marriages[index] = { ...marriages[index], ...data };
        saveData();
        return true;
    }
    return false;
}

function deleteMarriage(id) {
    const index = marriages.findIndex(m => m.id === id);
    if (index !== -1) {
        marriages.splice(index, 1);
        saveData();
        return true;
    }
    return false;
}

// Add village contacts data
const villageContacts = {
    Okpekpe: {
        contactPerson: "Alhaji Ibrahim Musa",
        phone: "+234 801 234 5678",
        location: "Central Mosque, Okpekpe",
        email: "okpekpe@siciusouthibie.org"
    },
    Uluoke: {
        contactPerson: "Alhaji Suleiman Ahmed",
        phone: "+234 802 345 6789",
        location: "Jumu'at Mosque, Uluoke",
        email: "uluoke@siciusouthibie.org"
    },
    Anegbette: {
        contactPerson: "Alhaji Abdulrahman Bello",
        phone: "+234 803 456 7890",
        location: "Central Mosque, Anegbette",
        email: "anegbette@siciusouthibie.org"
    },
    Udochi: {
        contactPerson: "Alhaji Yusuf Mohammed",
        phone: "+234 804 567 8901",
        location: "Main Mosque, Udochi",
        email: "udochi@siciusouthibie.org"
    }
};

// Export functions
window.SICIU = {
    villages,
    villageContacts,
    imams: {
        getAll: () => imams,
        getByVillage: getImamsByVillage,
        add: addImam,
        update: updateImam,
        delete: deleteImam
    },
    children: {
        getAll: () => children,
        add: addChild,
        update: updateChild,
        delete: deleteChild
    },
    marriages: {
        getAll: () => marriages,
        add: addMarriage,
        update: updateMarriage,
        delete: deleteMarriage
    },
    getStats: () => ({
        totalImams: imams.length,
        totalChildren: children.length,
        totalMarriages: marriages.length,
        villageCounts: villages.reduce((acc, village) => {
            acc[village] = imams.filter(i => i.village === village).length;
            return acc;
        }, {})
    })
};

