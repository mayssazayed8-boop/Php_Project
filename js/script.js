
console.log("Car Rental Loaded");

function confirmDelete() {
    return confirm("Voulez-vous supprimer ?");
}

/* Show/hide the permis field based on selected role */
(function () {
    const roleSelect   = document.getElementById('role');
    const permisGroup  = document.getElementById('permis-group');

    if (!roleSelect || !permisGroup) return;

    function togglePermis() {
        permisGroup.classList.toggle('visible', roleSelect.value === 'client');
    }

    roleSelect.addEventListener('change', togglePermis);
    togglePermis();
})();
