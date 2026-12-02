
// Week 2 Day 3 - JavaScript Fundamentals

// 1. Arrow Function
const greet = () => {
    return "Hello, Welcome to JavaScript!";
};

// 2. Arrow Function with Parameters
const add = (a, b) => a + b;

// 3. Default Parameters
const welcomeUser = (name = "Guest") => {
    return `Welcome, ${name}!`;
};

// 4. Default Parameters
const multiply = (a = 2, b = 3) => a * b;

// 5. Rest Operator
const sumAll = (...numbers) => {
    return numbers.reduce((total, num) => total + num, 0);
};

// 6. Rest Operator
const findMaximum = (...numbers) => {
    return Math.max(...numbers);
};

// 7. Spread Operator
const combineArrays = (arr1, arr2) => {
    return [...arr1, ...arr2];
};

// 8. Spread Operator with Objects
const updateUser = (user, updates) => {
    return { ...user, ...updates };
};

// 9. Arrow Function with Array Methods
const doubleNumbers = (numbers) => {
    return numbers.map(num => num * 2);
};

// 10. Arrow Function with Filter
const getEvenNumbers = (numbers) => {
    return numbers.filter(num => num % 2 === 0);
};


// Testing the 10 functions
console.log(greet());
console.log(add(10, 20));
console.log(welcomeUser("Ayesha"));
console.log(multiply());
console.log(sumAll(10, 20, 30, 40));
console.log(findMaximum(10, 50, 30));
console.log(combineArrays([1, 2], [3, 4]));
console.log(updateUser({ name: "Ayesha", age: 20 }, { age: 21 }));
console.log(doubleNumbers([1, 2, 3, 4]));
console.log(getEvenNumbers([1, 2, 3, 4, 5, 6]));


// Promise Example

const fetchUserData = () => {
    return new Promise((resolve, reject) => {
        const success = true;

        if (success) {
            resolve("User data fetched successfully!");
        } else {
            reject("Failed to fetch user data.");
        }
    });
};

// Handling Promise
fetchUserData()
    .then((message) => {
        console.log(message);
    })
    .catch((error) => {
        console.log(error);
    });

// Async/Await Example

const getUser = async () => {
    try {
        const message = await fetchUserData();
        console.log("Async/Await:", message);
    } catch (error) {
        console.log("Error:", error);
    }
};

getUser();

// Fetch API - JSONPlaceholder

const fetchUsers = async () => {
    try {
        const response = await fetch(
            "https://jsonplaceholder.typicode.com/users"
        );

        if (!response.ok) {
            throw new Error("Failed to fetch users");
        }

        const users = await response.json();

        console.log("Users fetched successfully!");
        console.table(users);

    } catch (error) {
        console.log("Error fetching users:", error.message);
    }
};

fetchUsers();
