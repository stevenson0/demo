async function updateData() {
  try {
    const response = await fetch('data.php');
    const data = await response.json();

    document.getElementById('speed').textContent = data.speed ;
    document.getElementById('rpm').textContent = data.rpm;
    document.getElementById('gear').textContent = data.gear;
    document.getElementById('temp').textContent = data.temp;

    // console.log("Data updated:", data);
  } catch (error) {
    console.error("Error fetching data:", error);
  }
}

setInterval(updateData, 10000);

const dropdowns = document.querySelectorAll('.dropdown');
dropdowns.forEach(dropdown => {
  const button = dropdown.querySelector('.dropdown-toggle');

  dropdown.addEventListener('mouseenter', () => {
    const bsDropdown = new bootstrap.Dropdown(button);
    bsDropdown.show();
  });

  dropdown.addEventListener('mouseleave', () => {
    const bsDropdown = bootstrap.Dropdown.getInstance(button);
    bsDropdown.hide();
  });
});


const userBtn = document.getElementById('userBtn');
const profileCard = document.getElementById('profileCard');
const closeCard = document.getElementById('closeCard');

userBtn.addEventListener('click', () => {
  profileCard.classList.add('active');
});

closeCard.addEventListener('click', () => {
  profileCard.classList.remove('active');
});

// Optional: close when clicking outside the card
window.addEventListener('click', (e) => {
  if (e.target === profileCard) {
    profileCard.classList.remove('active');
  }
});
// something related to mobile view toggle button
const menuBtn = document.getElementById('menuBtn');
const navMenu = document.getElementById('navMenu');

menuBtn.addEventListener('click', () => {
  navMenu.classList.toggle('active');
});
