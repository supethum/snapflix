document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat.available');
    const bookButton = document.getElementById('book-btn');

  // Function to count selected seats
  function countSelectedSeats() {
    const selectedSeats = document.querySelectorAll('.seat.selected');
    return selectedSeats.length;
  }

    // Handle seat click
    seats.forEach(seat => {
      seat.addEventListener('click', () => {
        seat.classList.toggle('selected');
      });
    });

    // Handle booking action
    bookButton.addEventListener('click', () => {
      const selectedSeats = document.querySelectorAll('.seat.selected');
      const numberOfSeats = selectedSeats.length; // Count the number of selected seats
  
      if (numberOfSeats > 0) {
          // Mark selected seats as booked
          selectedSeats.forEach(seat => {
              seat.classList.remove('selected'); // Deselect after booking
              seat.classList.add('booked'); // Mark as booked
          });
          
          // Alert for successful selection
          alert(`${numberOfSeats} seat(s) selected successfully!`);
  
          // Construct URL for payment page
          const currentUrl = new URL(window.location.href);
          const paymentUrl = `snapflix/payment.php`;
          currentUrl.pathname = paymentUrl; // Change the pathname to the payment page
          currentUrl.searchParams.set('seats', numberOfSeats); // Append the seats parameter
  
          // Redirect to the payment page with the updated URL
          window.location.href = currentUrl.toString();
      } else {
          alert('Please select at least one seat to book.');
      }
    });
});
