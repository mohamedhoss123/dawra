# Dawra — Team Brief

**Read this first.** The full detailed version is in `docs/PROJECT-IDEA.md`.

**Product:** Dawra (دورة) — an AI-powered money tracking and savings-planning platform for university students.  
**Course:** Web Development — Semester 5  
**Today:** Thursday, 10 December 2026

---

## 1. The problem statement

### Copied verbatim from the official source

> **Problem 17 — Financial Inclusion: Consumer Facing**
>
> "A university student trying to manage her daily expenses but ends up with no money before the end of the month because she spends randomly. So what can we do to help her manage her spending?"
>
> — *Egypt's National FinTech Problem Statements*, Financial Inclusion — Consumer Facing, Problem 17

**Official source:**  
https://fintech-egypt.com/problem-statement-consumer-facing.php

### What it means in simple words

A student receives her allowance once at the start of the month. She spends on food, transport, coffee, subscriptions, and going out — usually in cash or by wallet. Because she has no clear plan and no daily feedback, the money quietly disappears. By the end of the month she has nothing left and cannot explain where it went.

**She does not need another bank app. She needs three simple answers:**

1. Where did my money go?
2. How much can I safely spend today?
3. How do I reach my savings goal and still finish the month?

**What we build for Problem 17:** the core of the MVP — the dashboard, transaction tracking, Safe to Spend Today, category budgets, and the AI coach.

---

## 2. The supporting problems

The instructor allows us to combine related problem statements. We use these two to complete the student's month. The statements below are copied exactly from the official source, including the original grammar.

### Problem 16 — Saving for an important future life event

> "A young adult trying to save money for an important future life event but he can't manage his savings. So what can we help him have a proper saving plan?"

**In simple words:** the student has a real goal — a laptop, a trip, a course, or an emergency fund — but no structure for reaching it. Saving feels like whatever is left at the end of the month, which is usually nothing.

**What we build for Problem 16:** savings goals with target amounts, deadlines, contributions, progress tracking, automatic completion, and a "monthly amount needed" calculation.

### Problem 14 — Paying bills on time

> "A customer fails to pay all his dues and commitments across different platforms on time but constantly paying overdue because he always forgets when his payments are due or what the correct amount is. So what can we do to provide a solution settle his payments on time and with the correct payment amount?"

**In simple words:** bills are spread across different apps and reminders. The student forgets a due date, pays late, and loses money to penalties or missed services.

**What we build for Problem 14:** a bill tracker with due dates, recurring bills, overdue and due-soon states, in-app reminders, and a "mark as paid" action that records the expense automatically.

**Same official source page:**  
https://fintech-egypt.com/problem-statement-consumer-facing.php

**Core problem = #17.** Problems 16 and 14 are supporting features, not a second project.

---

## 3. Our solution in one sentence

> **Dawra is an AI-powered money tracking and savings-planning platform that turns a student's allowance into a safe daily number, a realistic saving plan, and a coach that explains the "why" in Arabic or English.**

### The four pillars

| Pillar | What it means in the app |
|---|---|
| **Track** | The student logs expenses quickly. Dawra suggests categories and shows exactly where the money went. |
| **Plan** | Dawra calculates **Safe to Spend Today** and builds a monthly plan from income, bills, and savings goals. |
| **Save** | The student creates goals (laptop, trip, emergency fund) and tracks progress with a realistic monthly target. |
| **Coach** | **Dawra Assistant** answers questions such as *"Can I afford a 250 EGP concert tonight?"* using the student's real numbers. |

### The one number that matters

```
Safe to Spend Today =
    (Allowance + extra income
     − spent so far
     − money set aside for savings
     − bills still due this month)
    ÷ days remaining in the month
```

**Example:** Nour has EGP 6,000, has spent EGP 1,900, saved EGP 1,000, and has EGP 400 of bills left. There are 20 days left.

```
(6,000 − 1,900 − 1,000 − 400) ÷ 20 = EGP 135 per day
```

That is the number the dashboard shows her every morning.

---

## 4. The AI part — simple explanation

| AI feature | What it does | Example |
|---|---|---|
| **AI coach** | Answers questions about the student's own money | "Why is my shopping budget red?" |
| **Smart categorization** | Suggests a category from the description | "Uber to campus" → Transport |
| **Savings plan** | Turns a goal into a monthly amount | "Save 7,500 EGP in 5 months → 1,500 EGP/month" |
| **Spending forecast** | Warns early using the current pace | "At this pace, you'll run out by day 24" |
| **Smart insights** | Explains changes in plain language | "Food is 40% higher than last month" |

### The most important rule

> **The AI explains and coaches. The money math is calculated by the system.**

Why: AI can make up numbers. A financial app cannot. Safe-to-spend, budgets, and savings pace are **deterministic** (same input → same answer). The AI only talks about those calculated numbers through safe, read-only tools.

### What the AI must never do

- Move money or make payments.
- Invent a number that is not in the database.
- Give regulated financial advice (loans, investments, insurance).
- See another student's data.
- Ask for bank passwords or card numbers.

---

## 5. Who we are building for

**Primary user:** an Egyptian university student, 18–24, living on a monthly allowance or part-time income, spending mostly in cash and mobile wallets.

::: {.keep-together}
**Persona — Nour, 20, Cairo University:**

- Receives EGP 6,000 per month.
- Pays internet, mobile, and Spotify.
- Spends on food, metro, Uber, and outings.
- Wants to save for a MacBook before graduation.
- Runs out of money around day 20 and feels guilty asking her family for more.

**What Nour needs:** a daily answer, a realistic saving plan, and a coach that does not judge her.
:::

---

## 6. What is in the MVP

1. Secure account: register, login, profile, university, allowance, language.
2. Dashboard: allowance, spent, remaining, safe daily spend, days left, recent activity.
3. Money tracking: add/edit/delete transactions, categories, filters, search, CSV export.
4. Budgets: monthly limits per category, progress, alerts at 80% and 100%.
5. Savings goals: target, deadline, contributions, progress, completion.
6. Bills: due dates, recurring bills, overdue status, reminders, mark-as-paid.
7. AI coach: bilingual chat, grounded answers, suggested questions, fallback.
8. AI planning: smart category suggestions, monthly savings plan, spending forecast.
9. Insights: charts, month comparison, personalized tips, Dawra Score.
10. Gamification: streak and achievement badges.
11. Bilingual UI: English and Arabic with RTL support.
12. Demo account: realistic seeded student data for the pitch.

### Explicitly not in the MVP

- Real bank or wallet integrations.
- Real money movement or lending.
- Credit scoring.
- Native mobile apps.
- Voice input, receipt OCR, or autonomous AI actions.
- Social features between students.

---

## 7. Tech stack

| Layer | Technology | Why |
|---|---|---|
| Frontend | HTML, CSS, Bootstrap 5, JavaScript | Course requirement; responsive and fast |
| Charts | Chart.js | Category, trend, and daily spending charts |
| Backend | PHP + Laravel | Course requirement; security, validation, routing, ORM |
| Database | MySQL | Course requirement; relational data and reporting |
| AI | LLM API + Laravel `AssistantService` | Chat, explanations, smart categorization |
| Auth | Laravel Auth, hashed passwords, CSRF, rate limiting | Financial data needs strong basics |
| Testing | PHPUnit feature tests | Prove the core flows work |

**AI safety design:** the LLM gets only aggregated summaries and calls a fixed set of read-only tools. If the API fails, a deterministic fallback answers the core questions.

---

## 8. Implementation phases — one by one

Each phase ends with something visible and testable. Do not start the next phase until the "Done when" line is true.

### Phase 0 — Align and set up
**Goal:** everyone can run the project and knows the scope.

- Confirm the problem, MVP scope, and team roles.
- Create the GitHub repository and Laravel project.
- Create the MySQL database and `.env.example`.
- Set up Bootstrap, fonts, colors, base layout, and navigation.
- Create the documentation folders and pitch outline.
- Write a README with local setup steps.

**Done when:** all four members can run the app locally and open the same page.

**Suggested effort:** 2–3 days.

---

### Phase 1 — Accounts and onboarding
**Goal:** a student can create an account and enter the app.

- Register, login, logout.
- Password hashing, validation, CSRF, login rate limiting.
- Profile: name, email, university, monthly allowance, language.
- Auth screens and flash messages.
- Empty dashboard after registration.
- Demo login button for presentations.

**Done when:** a new student can register, log in, see the dashboard, and switch EN/AR.

**Suggested effort:** 3–4 days.

---

### Phase 2 — Money tracking
**Goal:** the student can record a full month of spending.

- Seed categories: food, transport, education, health, shopping, fun, bills, subscriptions, other.
- Transaction create/edit/delete.
- Income vs expense, payment method, date, description.
- Filter by month, type, category; search; CSV export.
- Dashboard totals: income, spent, remaining, recent transactions.
- Start the demo data seeder.

**Done when:** a student can log a month of expenses and see correct totals.

**Suggested effort:** 5–6 days.

---

### Phase 3 — Budgets and Safe to Spend
**Goal:** the app answers "how much can I spend today?"

- Monthly budgets per category.
- Progress bars and 80%/100% alerts.
- Copy budgets from last month.
- Safe-to-Spend calculation with days left, bills, and savings.
- Dashboard cards and budget page.

**Done when:** the dashboard shows a correct daily number that changes after each expense.

**Suggested effort:** 5–6 days.

---

### Phase 4 — Savings goals
**Goal:** the student can plan and track a real goal.

- Create/edit/delete goals with target, deadline, icon, color.
- Add and remove contributions.
- Automatic progress and completion.
- "Monthly amount needed" calculation.
- Dashboard goal cards and goal detail page.

**Done when:** a goal completes automatically when contributions reach the target.

**Suggested effort:** 4–5 days.

---

### Phase 5 — Bills and reminders
**Goal:** no more forgotten due dates.

- Bill create/edit/delete with amount and due date.
- Recurring bills: weekly, monthly, yearly.
- Overdue and due-soon states.
- Mark as paid → automatically creates an expense transaction.
- Recurring bill automatically creates the next occurrence.
- In-app notification center and scheduled reminder command.

**Done when:** paying a bill updates the dashboard, creates the expense, and schedules the next one.

**Suggested effort:** 4–5 days.

---

### Phase 6 — AI layer
**Goal:** the platform becomes genuinely AI-powered and safe.

- Chat panel with suggested questions.
- `AssistantService` + provider-agnostic `LlmClient`.
- Read-only tools: month summary, budget status, spending breakdown, upcoming bills, goal progress, recent transactions.
- System prompt with tone, language, refusal rules, and "never invent numbers".
- Smart category suggestions (rules first, LLM fallback).
- Monthly savings plan generator with AI explanation.
- Spending forecast with early warning.
- Rate limit, timeout, token cap, and clear-history button.
- Deterministic fallback for the top questions.
- Disclaimer: "Dawra explains your budget. It is not a financial advisor."

**Done when:** the assistant answers the top 10 questions with the same numbers as the dashboard, refuses unsafe questions, and still works when the AI API is disabled.

**Suggested effort:** 6–8 days.

---

### Phase 7 — Insights, score, and gamification
**Goal:** the student understands the month and wants to come back.

- Category breakdown chart.
- Six-month income vs expense trend.
- Daily spending chart.
- Rule-based insights: top category, month comparison, budget pressure, next bill, goal pace.
- Dawra Score: budgets, savings, bills, logging habit.
- Streak and achievement badges.

**Done when:** the insights page tells a coherent story and the score changes with real data.

**Suggested effort:** 4–5 days.

---

### Phase 8 — Bilingual and UX polish
**Goal:** the product feels finished in both languages.

- Complete Arabic translation.
- RTL audit on every page.
- Mobile and tablet check.
- Empty states, error states, and loading states.
- Accessible labels, focus states, and readable contrast.
- Consistent EGP formatting.

**Done when:** every screen works in English and Arabic, on desktop and mobile, with no untranslated text.

**Suggested effort:** 3–4 days.

---

### Phase 9 — Testing, security, and demo data
**Goal:** the demo cannot break.

- Feature tests: auth, transactions, budgets, goals, bills, assistant fallback.
- Authorization tests: a user cannot access another user's data.
- Validation tests for every form.
- Security review: CSRF, mass assignment, rate limits, session security.
- Final demo seeder with a realistic month.
- Test the setup on a clean machine.

**Done when:** the test suite passes and the demo account works from a fresh database.

**Suggested effort:** 4–5 days.

---

### Phase 10 — Documentation and pitch
**Goal:** the submission is complete and the story is clear.

- Technical documentation: requirements, stack justification, implementation plan, function decomposition, user manual.
- Bonus System Analysis & Design report: use-case, class, sequence, ER diagrams, DFD, database design.
- Pitch deck: problem, users, solution, demo, value, next steps.
- Demo script and screenshots.
- Record a backup demo video.

**Done when:** documents are exported, the pitch is rehearsed three times, and the backup video is ready.

**Suggested effort:** 4–5 days.

---

### Phase 11 — Final rehearsal and submission
**Goal:** submit calmly.

- Full run-through with a timer.
- Fix only blocking bugs.
- Check every submission requirement.
- Submit MVP, pitch, and documentation.

**Done when:** the submission checklist is complete and the team has practiced the demo end to end.

**Suggested effort:** 1–2 days.
