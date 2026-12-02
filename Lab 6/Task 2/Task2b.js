let numbers = [10, 20, 30, 40, 50];

function searchElement(arr, element) {

    for (let i = 0; i < arr.length; i++) {

        if (arr[i] === element) {
            return "Element found at index " + i;
        }

    }

    return "Element not found";
}

console.log(searchElement(numbers, 30));