function addnum(a, b) {
  return a + b;
}

function showSum() {
  let a = 73;
  let b = 29;

  let result = addnum(a, b);

  document.getElementById("result").innerHTML = "Result:" + result;
  console.log(result);

  if (result > 100) {
    alert("the number is more than 100");
  }
}
