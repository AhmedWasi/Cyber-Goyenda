// =======================
// LOAD INCIDENTS
// =======================
async function loadIncidents() {
    const res = await fetch('backend/admin/get-incidents.php');
    const data = await res.json();

    let total = 0, completed = 0, pending = 0;

    const table = document.getElementById('incidentTable');
    const incidentSelect = document.getElementById('incidentSelect');

    table.innerHTML = '';
    incidentSelect.innerHTML = '';

    data.forEach(i => {
        total++;

        if (i.admin_status === 'completed') completed++;
        else pending++;

        table.innerHTML += `
        <tr class="border-b border-gray-700">
            <td class="p-2">${i.id}</td>
            <td class="p-2">${i.username}</td>
            <td class="p-2">${i.type}</td>
            <td class="p-2">${i.severity}</td>
            <td class="p-2">${i.admin_status}</td>
            <td class="p-2">${i.expert_name ?? '-'}</td>
            <td class="p-2 space-x-2">
                <button onclick="markComplete(${i.id})"
                    class="text-green-400 hover:underline">
                    Complete
                </button>
                <button onclick="deleteIncident(${i.id})"
                    class="text-red-400 hover:underline">
                    Delete
                </button>
            </td>
        </tr>`;

        incidentSelect.innerHTML += `
            <option value="${i.id}">
                #${i.id} - ${i.type}
            </option>`;
    });

    document.getElementById('total').innerText = total;
    document.getElementById('completed').innerText = completed;
    document.getElementById('pending').innerText = pending;
}

// =======================
// LOAD EXPERTS
// =======================
async function loadExperts() {
    const res = await fetch('backend/admin/get-experts.php');
    const data = await res.json();

    const select = document.getElementById('expertSelect');
    select.innerHTML = '';

    data.forEach(e => {
        select.innerHTML += `<option value="${e.name}">${e.name}</option>`;
    });
}

// =======================
// ASSIGN EXPERT
// =======================
const assignForm = document.getElementById('assignForm');

if (assignForm) {
    assignForm.addEventListener('submit', async e => {
        e.preventDefault();

        const fd = new FormData();
        fd.append('incident_id', document.getElementById('incidentSelect').value);
        fd.append('expert', document.getElementById('expertSelect').value);

        await fetch('backend/admin/assign-expert.php', {
            method: 'POST',
            body: fd
        });

        loadIncidents();
    });
}

// =======================
// MARK COMPLETE
// =======================
async function markComplete(id) {
    const fd = new FormData();
    fd.append('id', id);

    await fetch('backend/admin/mark-complete.php', {
        method: 'POST',
        body: fd
    });

    loadIncidents();
}

// =======================
// DELETE INCIDENT
// =======================
async function deleteIncident(id) {
    if (!confirm('Are you sure?')) return;

    const fd = new FormData();
    fd.append('id', id);

    await fetch('backend/admin/delete-incident.php', {
        method: 'POST',
        body: fd
    });

    loadIncidents();
}

// =======================
// LOAD EXPERT REQUESTS
// =======================
async function loadExpertRequests() {
    const res = await fetch('backend/admin/get-expert-requests.php');
    const data = await res.json();

    const table = document.getElementById('expertRequestTable');
    table.innerHTML = '';

    if (!data || data.length === 0) {
        table.innerHTML = `
        <tr>
            <td colspan="6" class="p-4 text-center text-gray-400">
                No expert requests found
            </td>
        </tr>`;
        return;
    }

    data.forEach(r => {
        table.innerHTML += `
        <tr class="border-b border-gray-700">
            <td class="p-2">${r.id}</td>
            <td class="p-2">${r.full_name}</td>
            <td class="p-2">${r.email}</td>
            <td class="p-2">${r.reason}</td>
            <td class="p-2 text-yellow-400">${r.status}</td>
            <td class="p-2 space-x-2">
               <button 
                  onclick="approveRequest(${r.id})"
                  class="text-green-400 hover:underline">
                    ✔ Approve
                </button>

               <button 
                    onclick="rejectRequest(${r.id})"
                   class="text-red-400 hover:underline">
                 ✖ Reject
                </button>
            </td>

        </tr>`;
    });
}



// =======================
// APPROVE REQUEST
// =======================
async function approveRequest(requestId) {
    const fd = new FormData();
    fd.append('request_id', requestId);

    const res = await fetch('backend/admin/approve-request.php', {
        method: 'POST',
        body: fd
    });

    const data = await res.json();

    if (data.status === 'success') {
        loadExpertRequests();
    } else {
        alert('Approve failed');
    }
}



// =======================
// REJECT REQUEST
// =======================
async function rejectRequest(id) {
    if (!confirm('Reject this request?')) return;

    const fd = new FormData();
    fd.append('id', id);

    await fetch('backend/admin/reject-request.php', {
        method: 'POST',
        body: fd
    });

    loadExpertRequests();
}




// =======================
// INIT
// =======================
loadIncidents();
loadExperts();
loadExpertRequests();

// =======================
// ADMIN LOGOUT
// =======================
function adminLogout() {
    fetch('backend/admin/logout.php')
    .then(() => {
        window.location.href = 'index.html';
    });
}
