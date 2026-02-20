function openPopup(name, address, blood, phone) {
  document.getElementById("popupName").innerText = name;
  document.getElementById("popupAddress").innerText = address;
  document.getElementById("popupBlood").innerText = blood;

  document.getElementById("whatsappLink").href =
    "https://wa.me/" + phone.replace("+", "") +
    "?text=Hello,%20I%20need%20blood%20urgently.";

  document.getElementById("popup").style.display = "flex";
}

function closePopup() {
  document.getElementById("popup").style.display = "none";
}
