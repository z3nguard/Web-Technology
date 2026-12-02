let numbers = [50, 20, 40, 10, 30];

function sortArray(arr) {

    return arr.sort(function(a, b) {
        return a - b;
    });

}

console.log(sortArray(numbers));