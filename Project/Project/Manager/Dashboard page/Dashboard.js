function updatePercentage(bloodType, percent) {
    document.getElementById(bloodType + '-percent').innerText = percent.toFixed(2) + '%';
    document.getElementById(bloodType + '-fill').style.width = percent + '%';
}

var bloodReservesPercent = {
    "a-positive": 30,
    "o-positive": 40,
    "b-positive": 20,
    "ab-positive": 10
};

for (var bloodType in bloodReservesPercent) {
    updatePercentage(bloodType, bloodReservesPercent[bloodType]);
}