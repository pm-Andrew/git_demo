<?php
// Simulated note structure
$notes = [
    'oop-intro' => [
        'title' => 'The Four Pillars of Object-Oriented Programming',
        'tags' => ['programming', 'oop', 'concepts', 'start-here'],
        'content' => '
        <p>Object-Oriented Programming (OOP) is a programming paradigm that organizes code around <strong>objects</strong> — self-contained units that bundle data and behavior together. Rather than writing a long sequence of instructions, you model your program as a collection of interacting objects.</p>
        <p>OOP is built on four foundational pillars. Each pillar addresses a different concern in software design, and together they make code more organized, reusable, and maintainable.</p>
        <h2>The Four Pillars</h2>
        <p><a href="?note=oop-encapsulation" class="internal-link">Encapsulation</a> is the practice of hiding internal implementation details and exposing only what is necessary. Objects manage their own data and protect it from unintended interference.</p>
        <p><a href="?note=oop-inheritance" class="internal-link">Inheritance</a> allows a class to derive properties and behaviors from another class, enabling code reuse and the modeling of hierarchical relationships.</p>
        <p><a href="?note=oop-polymorphism" class="internal-link">Polymorphism</a> allows objects of different types to be treated through a shared interface. The same method call can produce different behavior depending on the object it is invoked on.</p>
        <p><a href="?note=oop-abstraction" class="internal-link">Abstraction</a> is the practice of exposing only the essential characteristics of an object while hiding unnecessary complexity — letting programmers work with ideas rather than implementation details.</p>
        <h2>Why they matter</h2>
        <p>These pillars are not independent rules — they reinforce each other. Inheritance and polymorphism work together to build flexible class hierarchies. Encapsulation and abstraction work together to manage complexity. Mastering all four is the foundation of writing clean, scalable object-oriented code.</p>
    ',
        'links' => ['oop-encapsulation', 'oop-inheritance', 'oop-polymorphism', 'oop-abstraction'],
        'backlinks' => [],
    ],

    'oop-encapsulation' => [
        'title' => 'Encapsulation',
        'tags' => ['programming', 'oop', 'pillars'],
        'content' => '
        <p><strong>Encapsulation</strong> is the practice of bundling data and the methods that operate on that data into a single unit — the class — and restricting direct access to some of its internal components. It is one of the four pillars of <a href="?note=oop-intro" class="internal-link">Object-Oriented Programming</a>.</p>
        <blockquote>You don\'t need to know how a car engine works in order to drive. You just turn the key.</blockquote>
        <h2>The core idea</h2>
        <p>A class exposes a <strong>public interface</strong> — the methods and properties other code is allowed to use — while keeping its internal state private. This means the internal implementation can change without breaking anything that depends on the class, as long as the public interface stays the same.</p>
        <h2>Access modifiers</h2>
        <p>In most OOP languages like C#, encapsulation is enforced using <strong>access modifiers</strong>. The most common are <code>private</code>, which restricts access to within the class itself, and <code>public</code>, which allows access from anywhere. <code>protected</code> falls in between, allowing access within the class and any subclass.</p>
        <pre><code>public class BankAccount {
    private decimal balance; // hidden from outside

    public void Deposit(decimal amount) {
        if (amount > 0) balance += amount;
    }

    public decimal GetBalance() {
        return balance;
    }
}</code></pre>
        <p>In this example, no outside code can directly manipulate <code>balance</code>. It can only interact with it through the controlled methods <code>Deposit()</code> and <code>GetBalance()</code>.</p>
        <h2>Why it matters</h2>
        <p>Encapsulation protects the integrity of an object\'s state. It also reduces complexity — consumers of a class only need to understand its interface, not its internals. This makes large codebases far easier to reason about and maintain.</p>
        <p>This pillar supports the <strong>KISS principle</strong> (Keep It Simple) and makes code far easier to refactor safely over time.</p>
    ',
        'links' => ['oop-intro', 'oop-abstraction'],
        'backlinks' => ['oop-intro'],
    ],

    'oop-inheritance' => [
        'title' => 'Inheritance',
        'tags' => ['programming', 'oop', 'pillars'],
        'content' => '
        <p><strong>Inheritance</strong> allows a class to acquire the properties and methods of another class. The class being inherited from is called the <strong>parent</strong> (or base) class, and the class that inherits is called the <strong>child</strong> (or derived) class. It is one of the four pillars of <a href="?note=oop-intro" class="internal-link">Object-Oriented Programming</a>.</p>
        <blockquote>Dogs inherit the general characteristics of mammals. Hunting dogs inherit from all dogs. Specific breeds inherit from their category.</blockquote>
        <h2>The core idea</h2>
        <p>Inheritance models an <strong>is-a</strong> relationship. A <code>Dog</code> is an <code>Animal</code>. A <code>SavingsAccount</code> is a <code>BankAccount</code>. The child class gets everything the parent has, and can then extend or refine it with additional properties and methods of its own.</p>
        <pre><code>public class Animal {
    public string Name { get; set; }
    public void Breathe() => Console.WriteLine("Breathing...");
}

public class Dog : Animal {
    public void Fetch() => Console.WriteLine(Name + " fetches the ball!");
}</code></pre>
        <p>Here, <code>Dog</code> inherits <code>Name</code> and <code>Breathe()</code> from <code>Animal</code> without having to redefine them. It then adds its own behavior with <code>Fetch()</code>.</p>
        <h2>Inheritance chains</h2>
        <p>Inheritance can extend multiple levels deep. A <code>Wolfhound</code> could inherit from <code>Dog</code>, which inherits from <code>Animal</code>. Each level adds more specificity. However, deep inheritance chains can become difficult to maintain — it is generally advised to keep hierarchies shallow.</p>
        <h2>Why it matters</h2>
        <p>Inheritance directly supports the <strong>DRY principle</strong> (Don\'t Repeat Yourself). Common behavior is written once in the parent class and reused automatically in all child classes. It also supports the <strong>single responsibility principle</strong> by letting each class focus on what makes it unique. See also: <a href="?note=oop-polymorphism" class="internal-link">Polymorphism</a>, which builds directly on top of inheritance.</p>
    ',
        'links' => ['oop-intro', 'oop-polymorphism'],
        'backlinks' => ['oop-intro'],
    ],

    'oop-polymorphism' => [
        'title' => 'Polymorphism',
        'tags' => ['programming', 'oop', 'pillars'],
        'content' => '
        <p><strong>Polymorphism</strong> comes from the Greek for "many shapes". It allows objects of different types to be treated through a common interface, with each object responding to the same method call in its own way. It is one of the four pillars of <a href="?note=oop-intro" class="internal-link">Object-Oriented Programming</a>.</p>
        <blockquote>The same message, sent to different objects, produces different behavior. That is the essence of polymorphism.</blockquote>
        <h2>The core idea</h2>
        <p>Rather than writing separate code to handle each possible type of object, polymorphism lets you write a single piece of code that works across many types. The runtime figures out which specific implementation to call based on the actual type of the object.</p>
        <h2>Overloading</h2>
        <p><strong>Method overloading</strong> is when a class defines multiple methods with the same name but different parameters. The compiler routes the call to the correct version based on the arguments passed.</p>
        <pre><code>public class Printer {
    public void Print(string text) { ... }
    public void Print(int number) { ... }
    public void Print(string text, int copies) { ... }
}</code></pre>
        <h2>Overriding</h2>
        <p><strong>Method overriding</strong> is when a child class provides its own implementation of a method already defined in the parent class. The parent defines the method as <code>virtual</code>, and the child uses <code>override</code> to replace it.</p>
        <pre><code>public class Animal {
    public virtual string Speak() => "...";
}

public class Dog : Animal {
    public override string Speak() => "Woof!";
}

public class Cat : Animal {
    public override string Speak() => "Meow!";
}</code></pre>
        <p>You can now loop over a list of <code>Animal</code> objects and call <code>Speak()</code> on each — every object responds correctly without the caller needing to know its specific type.</p>
        <h2>Interfaces</h2>
        <p>Interfaces extend polymorphism across unrelated class hierarchies. An interface defines a contract — a set of method signatures — with no implementation. Any class can implement the interface and provide its own behavior.</p>
        <pre><code>public interface IDrawable {
    void Draw();
}

public class Circle : IDrawable {
    public void Draw() => Console.WriteLine("Drawing a circle.");
}

public class Triangle : IDrawable {
    public void Draw() => Console.WriteLine("Drawing a triangle.");
}</code></pre>
        <p><code>Circle</code> and <code>Triangle</code> need not share any parent class — they just both fulfill the <code>IDrawable</code> contract. See also: <a href="?note=oop-inheritance" class="internal-link">Inheritance</a>.</p>
    ',
        'links' => ['oop-intro', 'oop-inheritance'],
        'backlinks' => ['oop-intro', 'oop-inheritance'],
    ],

    'oop-abstraction' => [
        'title' => 'Abstraction',
        'tags' => ['programming', 'oop', 'pillars'],
        'content' => '
        <p><strong>Abstraction</strong> is the process of reducing complexity by exposing only the essential features of an object and hiding everything else. It lets programmers work with high-level concepts without worrying about low-level details. It is one of the four pillars of <a href="?note=oop-intro" class="internal-link">Object-Oriented Programming</a>.</p>
        <blockquote>You interact with a TV through a remote control. You don\'t need to understand the circuitry inside to change the channel.</blockquote>
        <h2>The core idea</h2>
        <p>Abstraction is about designing the right interface for a class — deciding what to show and what to hide. It is closely related to <a href="?note=oop-encapsulation" class="internal-link">Encapsulation</a>, but the distinction matters: encapsulation is the <em>mechanism</em> (hiding data using access modifiers), while abstraction is the <em>design goal</em> (hiding complexity to simplify use).</p>
        <h2>Abstract classes</h2>
        <p>In C#, the <code>abstract</code> keyword defines a class that cannot be instantiated directly. It serves as a blueprint, defining some behavior while leaving other methods to be implemented by subclasses.</p>
        <pre><code>public abstract class Shape {
    public abstract double Area(); // must be implemented by subclasses

    public void Describe() {
        Console.WriteLine("This shape has an area of " + Area());
    }
}

public class Circle : Shape {
    public double Radius { get; set; }
    public override double Area() => Math.PI * Radius * Radius;
}

public class Rectangle : Shape {
    public double Width { get; set; }
    public double Height { get; set; }
    public override double Area() => Width * Height;
}</code></pre>
        <p>The caller uses <code>Describe()</code> on any <code>Shape</code> without caring how <code>Area()</code> is calculated. That detail is abstracted away.</p>
        <h2>Abstraction vs Encapsulation</h2>
        <p>These two are often confused. Think of it this way: abstraction happens at the <strong>design level</strong> — what should this object look like from the outside? Encapsulation happens at the <strong>implementation level</strong> — how do I protect the internal state? A well-designed class achieves both.</p>
        <h2>Why it matters</h2>
        <p>Abstraction is what makes large systems manageable. When every component hides its complexity behind a clean interface, you can build, test, and reason about each piece independently. It directly supports the principle of <strong>separation of concerns</strong> and enables teams to work on different parts of a system without constantly stepping on each other.</p>
    ',
        'links' => ['oop-intro', 'oop-encapsulation'],
        'backlinks' => ['oop-intro', 'oop-encapsulation'],
    ],
];

// Get current note
$currentKey = isset($_GET['note']) && array_key_exists($_GET['note'], $notes) ? $_GET['note'] : 'oop-intro';
$currentNote = $notes[$currentKey];
