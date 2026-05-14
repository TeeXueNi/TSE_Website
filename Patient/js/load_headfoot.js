// Function to load the header
// async function loadHeader() {
//   const headerElement = document.getElementById('header');
//   try {
//     const response = await fetch('header.html');
//     if (response.ok) {
//       const headerContent = await response.text();
//       headerElement.innerHTML = headerContent;
//     }
//   } catch (error) {
//     console.error('Error loading header:', error);
//   }
// }

// Function to load the footer
async function loadFooter() {
  const footerElement = document.getElementById('footer');
  try {
    const response = await fetch('footer.html');
    if (response.ok) {
      const footerContent = await response.text();
      footerElement.innerHTML = footerContent;
    }
  } catch (error) {
    console.error('Error loading footer:', error);
  }
}

// Load components when the page loads
document.addEventListener('DOMContentLoaded', () => {
  // loadHeader();
  loadFooter();
});