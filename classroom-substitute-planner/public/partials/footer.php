<script>

function assignSub(leave, sub, period, btn) {
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Assigning...';
    btn.disabled = true;
    
    fetch("ajax/admin_actions.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `action=assign&leave_id=${leave}&sub_id=${sub}&period=${period}`
    })
    .then(r => r.text())
    .then(res => {
        if(res == "assigned") {
            btn.innerHTML = '<i class="fas fa-check me-1"></i>Assigned';
            btn.classList.remove("btn-success", "btn-primary");
            btn.classList.add("btn-secondary");
            
           
            btn.style.transform = "scale(1.1)";
            setTimeout(() => {
                btn.style.transform = "scale(1)";
            }, 200);
        } else {
            btn.innerHTML = originalText;
            btn.disabled = false;
            showToast("Assignment failed. Please try again.", "error");
        }
    })
    .catch(err => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        showToast("Connection error. Please try again.", "error");
    });
}


function approveLeave(leave) {
    if(!confirm("Are you sure you want to approve this leave request?")) {
        return;
    }
    
    fetch("ajax/admin_actions.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `action=approve&leave_id=${leave}`
    })
    .then(r => r.text())
    .then(res => {
        if(res == "approved") {
            showToast("Leave approved successfully!", "success");
            setTimeout(() => {
                window.location = "admin-dashboard.php";
            }, 1500);
        } else {
            showToast("Please assign substitutes for all periods first.", "warning");
        }
    })
    .catch(err => {
        showToast("Connection error. Please try again.", "error");
    });
}


function rejectLeave(leave) {
    if(!confirm("Are you sure you want to reject this leave request?")) {
        return;
    }
    
    fetch("ajax/admin_actions.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `action=reject&leave_id=${leave}`
    })
    .then(r => r.text())
    .then(() => {
        showToast("Leave request rejected.", "info");
        setTimeout(() => {
            window.location = "admin-dashboard.php";
        }, 1500);
    })
    .catch(err => {
        showToast("Connection error. Please try again.", "error");
    });
}


function showToast(message, type = "info") {
    const toastContainer = document.getElementById("toastContainer") || createToastContainer();
    
    const colors = {
        success: "#10b981",
        error: "#ef4444",
        warning: "#f59e0b",
        info: "#3b82f6"
    };
    
    const icons = {
        success: "fa-check-circle",
        error: "fa-exclamation-circle",
        warning: "fa-exclamation-triangle",
        info: "fa-info-circle"
    };
    
    const toast = document.createElement("div");
    toast.className = "custom-toast";
    toast.style.cssText = `
        background: white;
        border-left: 4px solid ${colors[type]};
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideIn 0.3s ease;
    `;
    
    toast.innerHTML = `
        <i class="fas ${icons[type]}" style="color: ${colors[type]}; font-size: 1.5rem;"></i>
        <span style="flex: 1; color: #334155; font-weight: 500;">${message}</span>
        <i class="fas fa-times" style="cursor: pointer; color: #94a3b8;" onclick="this.parentElement.remove()"></i>
    `;
    
    toastContainer.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = "slideOut 0.3s ease";
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

function createToastContainer() {
    const container = document.createElement("div");
    container.id = "toastContainer";
    container.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 400px;
    `;
    document.body.appendChild(container);
    
    const style = document.createElement("style");
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    return container;
}


document.addEventListener('DOMContentLoaded', function() {
    document.documentElement.style.scrollBehavior = 'smooth';
});
</script>

</body>
</html>