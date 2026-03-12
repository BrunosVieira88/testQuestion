# testQuestion
Advent of Code 2024 – Day 2 solution implemented in PHP. The script analyzes reactor reports and counts how many are safe based on monotonic level changes and allowed step differences (1–3) between adjacent values.


# Advent of Code 2024 – Day 2  
### Red-Nosed Reports (PHP Solution)

This repository contains my solution for **Day 2 of Advent of Code 2024**, implemented using **pure PHP**.

The challenge involves analyzing reactor reports to determine which ones are considered **safe** according to specific rules.

---

## 📖 Problem Summary

Each line of the input represents a **report** consisting of a sequence of numbers called **levels**.

Example:


7 6 4 2 1
1 2 7 8 9
9 7 6 2 1
1 3 2 4 5
8 6 4 4 1
1 3 6 7 9


A report is considered **safe** if:

1. The levels are **strictly increasing** or **strictly decreasing**.
2. The difference between adjacent levels is **at least 1 and at most 3**.

---

## ✅ Example

| Report | Result | Reason |
|------|------|------|
| `7 6 4 2 1` | ✅ Safe | Always decreasing (diff ≤ 3) |
| `1 2 7 8 9` | ❌ Unsafe | Increase of 5 |
| `9 7 6 2 1` | ❌ Unsafe | Decrease of 4 |
| `1 3 2 4 5` | ❌ Unsafe | Direction changes |
| `8 6 4 4 1` | ❌ Unsafe | Equal values |
| `1 3 6 7 9` | ✅ Safe | Always increasing |

**Safe reports in example:** `2`

---

## ⚙️ Requirements

- PHP **8+**
- No external dependencies

---

## 🚀 Running the Solution

Clone the repository:

```bash
git clone https://github.com/yourusername/advent-of-code-2024-day2
cd advent-of-code-2024-day2
