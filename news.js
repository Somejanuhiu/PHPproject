
function calculateBMI() {
    let weight = document.getElementById("weight").value;
    let height = document.getElementById("height").value;

    if (weight === "" || height === "") {
        document.getElementById("result").innerHTML = "Please enter both weight and height.";
        return;
    }

    height = height / 100;

    let bmi = weight / (height * height);

    let resultText = `Your BMI is ${bmi.toFixed(2)}. `;
    
    if (bmi < 18.5) {
        resultText += "You are underweight.";
    } else if (bmi >= 18.5 && bmi < 24.9) {
        resultText += "You have a normal weight.";
    } else if (bmi >= 25 && bmi < 29.9) {
        resultText += "You are overweight.";
    } else {
        resultText += "You are obese.";
    }

    document.getElementById("result").innerHTML = resultText;
}
