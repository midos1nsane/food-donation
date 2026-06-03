/*Login*/

function validateLoginForm() {
  let username = document.getElementById("username").value.trim();
  let password = document.getElementById("password").value.trim();

  if (username === "" || password === "") {
    alert("Please fill in all fields.");
    return false;
  }

  return true;
}

/*Services*/

let selectedService = null;

function selectService(item) {
  let services = document.querySelectorAll(".servicesList li");
  for (let li of services) {
    li.style.backgroundColor = "";
  }

  item.style.backgroundColor = "#dcdde1";
  selectedService = item;

  document.getElementById("editBtn").style.display = "inline-block";
  document.getElementById("deleteBtn").style.display = "inline-block";

  document.getElementById("serviceName").value = item.textContent;
}

/* Add, Edit, Delete Services */

function AddService() {
  let serviceName = document.getElementById("serviceName").value.trim();
  let serviceDesc = document.getElementById("serviceDesc").value.trim();

  if (serviceName === "" || serviceDesc === "") {
    alert("Please fill all the fields");
    return;
  }

  let services = document.querySelectorAll(".servicesList li");
  for (let serviceItem of services) {
    if (serviceItem.textContent.toLowerCase() === serviceName.toLowerCase()) {
      alert("This service already exists");
      return;
    }
  }

  // Add Service to the list
  let lists = document.querySelectorAll(".servicesList");
  let li = document.createElement("li");
  li.textContent = serviceName;
  li.onclick = function () {
    selectService(this);
  };

  lists[0].appendChild(li);

  document.getElementById("serviceName").value = "";
  document.getElementById("serviceDesc").value = "";

  alert("Service added successfully");
}

function EditService() {
  let newName = document.getElementById("serviceName").value.trim();

  if (newName === "") {
    alert("Service name cannot be empty");
    return;
  }

  // Duplicate check while editing
  let services = document.querySelectorAll(".servicesList li");
  for (let li of services) {
    if (
      li !== selectedService &&
      li.textContent.toLowerCase() === newName.toLowerCase()
    ) {
      alert("This service already exists");
      return;
    }
  }

  selectedService.textContent = newName;

  alert("Service updated successfully");
}

function DeleteService() {
  if (!confirm("Are you sure you want to delete this service?")) {
    return;
  }

  selectedService.remove();
  selectedService = null;

  document.getElementById("serviceName").value = "";
  document.getElementById("serviceDesc").value = "";

  document.getElementById("editBtn").style.display = "none";
  document.getElementById("deleteBtn").style.display = "none";

  alert("Service deleted successfully");
}

/*Volunteer*/

function approve(btn) {
  const row = btn.closest("tr");
  const statusCell = row.querySelector(".status");

  statusCell.textContent = "Approved";
  statusCell.style.color = "green";

  btn.disabled = true;
  btn.nextElementSibling.disabled = true;
}

function reject(btn) {
  const row = btn.closest("tr");
  const statusCell = row.querySelector(".status");

  statusCell.textContent = "Rejected";
  statusCell.style.color = "red";

  btn.disabled = true;
  btn.previousElementSibling.disabled = true;
}

/*Feedback*/

function markReviewed(btn) {
  const row = btn.closest("tr");
  const statusCell = row.querySelector(".status");

  statusCell.textContent = "Reviewed";
  statusCell.style.color = "green";

  btn.disabled = true;
}
