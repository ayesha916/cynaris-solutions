
// Week 1 Day 3 - JavaScript ES6+

// 1. Sample ES5 code refactored using ES6+
const student = {
    name: "Ayesha",
    course: "BCA",
    year: 3
};

// Object destructuring
const { name, course, year } = student;

// Arrow function and template literal
const studentInfo = () => {
    return `${name} is studying ${course}, Year ${year}.`;
};

console.log(studentInfo());

// 2. Dataset
const courses = [
    { name: "HTML", category: "Frontend", duration: 10 },
    { name: "CSS", category: "Frontend", duration: 15 },
    { name: "JavaScript", category: "Frontend", duration: 20 },
    { name: "Node.js", category: "Backend", duration: 25 },
    { name: "MongoDB", category: "Backend", duration: 15 }
];

// Array destructuring
const [firstCourse, secondCourse] = courses;
console.log(firstCourse.name, secondCourse.name);

// 3. filter() - Filter frontend courses
const frontendCourses = courses.filter(
    ({ category }) => category === "Frontend"
);

console.log("Frontend Courses:", frontendCourses);

// 4. map() - Get course names
const courseNames = courses.map(({ name }) => name);

console.log("Course Names:", courseNames);

// 5. reduce() - Calculate total duration
const totalDuration = courses.reduce(
    (total, { duration }) => total + duration, 0
);

console.log("Total Duration:", totalDuration, "hours");

// 6. Interactive component using event listeners
const courseList = document.getElementById("courseList");
const filterSelect = document.getElementById("filterSelect");
const totalHours = document.getElementById("totalHours");

const displayCourses = (selectedCategory = "All") => {
    const filteredCourses = courses.filter(({ category }) =>
        selectedCategory === "All" || category === selectedCategory
    );

    courseList.innerHTML = filteredCourses.map(({ name, category, duration }) => `
        <div class="course-card">
            <h3>${name}</h3>
            <p>Category: ${category}</p>
            <p>Duration: ${duration} hours</p>
        </div>
    `).join("");

    const hours = filteredCourses.reduce(
        (total, course) => total + course.duration, 0
    );

    totalHours.textContent = `Total Duration: ${hours} hours`;
};

// Event listener
filterSelect.addEventListener("change", (event) => {
    displayCourses(event.target.value);
});

// Display all courses initially
displayCourses();
