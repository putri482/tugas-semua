function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");

  if (sidebar.style.left === "-240px") {
    sidebar.style.left = "0";
  } else {
    sidebar.style.left = "-240px";
  }
}
