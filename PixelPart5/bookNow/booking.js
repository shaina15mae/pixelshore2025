const rooms = [
  { name: "Maria Room", capacityMin: 2, capacityMax: 3 },
  { name: "Nancy Room", capacityMin: 4, capacityMax: 6 },
  { name: "Olivia Room", capacityMin: 1, capacityMax: 2 },
  { name: "La Casita", capacityMin: 15, capacityMax: 20 },
  { name: "La Famiglia", capacityMin: 15, capacityMax: 20 },
];

let cart = [];

function filterRooms() {
  const guests = parseInt($("#guests").val(), 10);
  const checkIn = $("#checkIn").val();
  const checkOut = $("#checkOut").val();

  const $roomList = $("#roomList");
  $roomList.empty();

  if (!guests || !checkIn || !checkOut) {
    $roomList.html(
      '<div class="col-12"><p class="text-muted">Please select a check-in date, check-out date, and number of guests.</p></div>'
    );
    return;
  }

  const availableRooms = rooms.filter(
    (room) => guests >= room.capacityMin && guests <= room.capacityMax
  );

  if (availableRooms.length === 0) {
    $roomList.html(
      '<div class="col-12"><p class="text-danger">No rooms available for the selected number of guests.</p></div>'
    );
    return;
  }

  availableRooms.forEach((room) => {
    const roomHtml = `
        <div class="col-md-6">
          <div class="room-card">
            <h5>${room.name}</h5>
            <p>Capacity: ${room.capacityMin} - ${room.capacityMax} guests</p>
            <button class="btn btn-primary btn-sm add-to-cart" data-room='${JSON.stringify(
              room
            )}'>Add to Cart</button>
          </div>
        </div>
      `;
    $roomList.append(roomHtml);
  });
}

function renderCart() {
  const $cart = $("#cart");
  $cart.empty();

  if (cart.length === 0) {
    $cart.html('<p class="text-muted cart-empty">No rooms added yet.</p>');
    return;
  }

  cart.forEach((room, index) => {
    $cart.append(`
        <div class="cart-item">
          <strong>${room.name}</strong>
          <span>Capacity: ${room.capacityMin}-${room.capacityMax}</span>
          <button class="btn btn-sm btn-danger remove-from-cart" data-index="${index}">Remove</button>
        </div>
      `);
  });
}

$(document).ready(function () {
  // Filter rooms whenever inputs change
  $("#checkIn, #checkOut, #guests").on("change", filterRooms);

  // Add to cart
  $(document).on("click", ".add-to-cart", function () {
    const room = JSON.parse($(this).attr("data-room"));
    cart.push(room);
    renderCart();
  });

  // Remove from cart
  $(document).on("click", ".remove-from-cart", function () {
    const index = $(this).data("index");
    cart.splice(index, 1);
    renderCart();
  });
});
