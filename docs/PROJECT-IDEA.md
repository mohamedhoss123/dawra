# Dawra — AI-Powered Money Tracking & Savings Planning

### Project Idea & Problem Definition

**Course:** Web Development — Semester 5  
**Problem source:** Egypt's National FinTech Problem Statements  
**Track:** Financial Inclusion — Consumer Facing  
**Selected problem:** Problem 17  
**Product name:** Dawra (دورة) — *"Track smarter. Save on purpose. Own your month."*  
**AI layer:** Dawra Assistant + smart planning (categorization, savings plan, forecast).

---

## 1. The problem we chose

> **Problem 17 — Financial Inclusion: Consumer Facing**
>
> "A university student trying to manage her daily expenses but ends up with no money before the end of the month because she spends randomly. So what can we do to help her manage her spending?"
>
> — *Egypt's National FinTech Problem Statements*, Financial Inclusion — Consumer Facing, Problem 17  
> Source: <https://fintech-egypt.com/problem-statement-consumer-facing.php>

This is the primary problem statement our project addresses. The instructor's brief allows teams to combine related problem statements, so the MVP also borrows two adjacent consumer problems that share the same user and the same monthly money cycle:

- **Problem 16:** a young adult cannot manage savings for an important future life event and needs a proper saving plan.
- **Problem 14:** a customer keeps paying late because he forgets when payments are due or what the correct amount is.

We are **not** claiming to solve all three tracks. The core problem is #17; savings goals and bill reminders are supporting features that make the solution complete for a student's real month.

### The problem statement in Arabic (unofficial translation)

> "طالبة جامعية تحاول إدارة مصروفها اليومي ولكن ينتهي بها الأمر بلا نقود قبل نهاية الشهر لأنها تنفق بشكل عشوائي. فماذا يمكننا أن نفعل لمساعدتها على إدارة إنفاقها؟"

---

## 2. Why this problem matters

For many Egyptian university students, money arrives once — usually as a monthly allowance or a small part-time income — and then disappears through dozens of small, invisible decisions: a coffee here, a microbus there, a food delivery at midnight. The problem is not that students are careless. The problem is that they are asked to manage a month of money with **no plan, no feedback, and no early warning**.

The problem statement highlights four underlying pains:

1. **Spending is invisible.** Cash and wallet payments leave no useful record, so students cannot answer the basic question: *where did my money go?*
2. **The month has no plan.** The allowance is treated as one large amount instead of being divided across the days and obligations ahead.
3. **Small leaks become a crisis.** Repeated small purchases feel harmless individually but consume the budget before the important expenses arrive.
4. **There is no early warning.** Students discover the shortage only when the money is already gone, which leads to borrowing, skipping meals, or asking family for more.

The result is a monthly cycle of stress and dependence: a good first week, a tight third week, and a last week spent waiting for the next allowance. The student does not build the financial habits that later make salaries, loans, and savings manageable.

### What existing tools miss

- **Bank apps** are designed to show balances and transactions, not to help a student plan a small monthly allowance. They are also often English-first and full of financial jargon.
- **Notes apps and spreadsheets** require discipline before they provide any value; the student must already know what to track.
- **Global budgeting apps** are built around foreign currencies, bank integrations, and subscription pricing. They do not fit the Egyptian reality of cash, mobile wallets, family allowances, and EGP.
- **Financial literacy content** explains concepts but does not intervene at the moment of spending.

There is a gap for a tool that is **simple enough to use daily, local enough to feel relevant, and smart enough to say: "you can safely spend this much today."**

---

## 3. Who we are solving it for

### Primary user: the Egyptian university student

- Age 18–24, studying at a public or private university.
- Lives on a monthly allowance from family, a part-time job, freelance work, or a combination.
- Spends mostly in cash and mobile wallets, with occasional cards.
- Uses a smartphone daily but has little formal financial education.
- Wants to save for something concrete: a laptop, a trip, a course, an emergency fund, or graduation.
- Is more comfortable in Arabic, English, or a mix of both.

### Persona: Nour, 20, Cairo University

Nour receives **EGP 6,000** at the start of each month. Her fixed costs include internet, a mobile plan, and a music subscription. She buys food on campus, takes the metro and occasional Ubers, goes out with friends, and is trying to save for a MacBook before graduation.

By the 20th of the month she usually has less than EGP 500 left. She cannot explain where the money went, she occasionally pays a bill late, and she feels guilty asking her family for more. She has tried a notes app but stopped using it after four days.

**What Nour needs is not another ledger. She needs a daily answer:** *"How much can I spend today without breaking my month?"* — and, when she is confused, a plain-language explanation of **why**.

### Secondary users

- **Parents and guardians** who send the allowance and want the student to build independence without constant supervision.
- **University student activities and financial-literacy programs** that need a practical tool to accompany awareness sessions.
- **FinTechs and banks** looking for a trusted, youth-friendly entry point into digital financial services.

---

## 4. The idea

> **Dawra is a bilingual, AI-powered money tracking and savings-planning platform for university students. It turns a monthly allowance into a clear daily spending number, builds a personalized saving plan, and explains every decision through an AI coach.**

The name **Dawra (دورة)** means "cycle" — the monthly money cycle that the student learns to control.

The platform stands on four pillars:

1. **Track** — fast expense logging, smart category suggestions, and a clear monthly picture of where the money went.
2. **Plan** — a personalized monthly savings plan built from the student's income, fixed bills, goals, and real spending pace.
3. **Save** — goal-based saving with deadlines, contributions, progress, and an adaptive monthly target.
4. **Coach** — **Dawra Assistant**, an AI chatbot that answers questions, explains trade-offs, and suggests the next realistic action in Arabic or English.

Dawra answers four questions in one place:

1. **Where did my money go?** — fast expense logging with local categories and a clear monthly overview.
2. **How much can I spend today?** — a *Safe to Spend Today* number that updates after every expense and accounts for upcoming bills and savings.
3. **Will I make it to the end of the month — and reach my goals?** — budgets, savings goals, bill reminders, forecasts, insights, and a simple financial health score.
4. **What should I do next?** — ask the **Dawra Assistant** to turn the numbers into a concrete next step.

### The core calculation

The central idea is a daily spending guardrail:

```
Safe to Spend Today =
    (Monthly allowance + extra income
     − Spent so far
     − Money set aside for savings
     − Bills still due this month)
    ÷ Days remaining in the month
```

If the number is healthy, the student gets permission to spend without guilt. If it is low, Dawra shows exactly which category or bill is creating the pressure. This turns an abstract budget into a decision the student can make **today**.

### What "AI-powered" means in Dawra

Money math should never be hallucinated. Dawra separates the **deterministic money engine** from the **AI layer**:

| Layer | What it does | How it works |
|---|---|---|
| **Money engine** | Safe-to-spend, budget math, savings pace, bill schedule, goal completion | Deterministic Laravel services with auditable calculations. The same number is shown everywhere. |
| **AI coach** | Answers questions, explains trade-offs, suggests next actions | LLM with read-only tools over the student's calculated summaries. Grounded, not generative guesswork. |
| **Smart categorization** | Suggests a category from a description such as "Uber to campus" or "koshary" | Keyword rules first, with an LLM fallback for unusual descriptions. The student can always override. |
| **Savings plan generator** | Builds a monthly plan from income, bills, goals, and past spending | Deterministic planner, with AI-generated plain-language explanations and adjustments. |
| **Spending forecast** | Warns that "at this pace, you will run out by day 24" | Statistical projection from the current month's pace, with an AI-written narrative. |
| **Insight engine** | Detects changes, anomalies, and budget pressure | Rule-based signals, optionally rephrased by the AI in the student's language. |

This separation is deliberate: **the AI explains and coaches; the money engine calculates.** That makes the platform trustworthy enough for a financial use case while still being genuinely AI-powered.

---

## 5. How Dawra solves each problem

| Student pain | What Dawra does | What the student gains |
|---|---|---|
| "I don't know where my money went." | One-tap expense logging with Egyptian categories (food, transport, university, mobile, etc.), cash/wallet/card labels, and a monthly category breakdown. | Visibility. The student sees the leaks instead of guessing. |
| "I spend randomly until the money is gone." | A live **Safe to Spend Today** figure, monthly category budgets, and alerts at 80% and 100% of each budget. | A daily plan and an early warning before the money runs out. |
| "I forget bills and pay late." | A bill tracker with due dates, recurring bills, in-app reminders, and a "mark as paid" action that records the expense automatically. | Fewer late payments, no surprise deductions, and a complete spending record. |
| "Saving feels impossible." | Savings goals with target amounts, deadlines, contribution tracking, progress bars, and a "monthly amount needed" calculation. | A realistic path to a laptop, trip, or emergency fund. |
| "I don't understand my own spending." | Rule-based insights: biggest category, month-over-month change, budget status, next bill, and goal pace. | Actionable guidance in plain language, not raw data. |
| "I have the numbers, but I still don't know what to do." | **Dawra Assistant** answers follow-up questions in chat, explains the reason behind a number, and suggests a realistic next step using the student's own data. | A conversation instead of a dashboard full of guilt. |
| "Budgeting apps are complicated and English-first." | A bilingual English/Arabic interface with full RTL support, EGP formatting, and student-friendly language. | A tool that feels built for them, not for a bank. |
| "I lose motivation after a few days." | A logging streak, achievement badges, and a **Dawra Score** built from budget adherence, savings, bill punctuality, and consistency. | Gentle gamification that rewards the habit, not just the result. |

---

## 6. The AI coach: Dawra Assistant

Dawra Assistant is the conversational face of the platform's AI layer. It sits on top of the same deterministic money engine that powers the dashboard, so its answers are grounded in the student's real numbers.

### 6.1 Why a chatbot — and why not a generic one

The problem statement is about **behaviour**, not information. A dashboard can show that the food budget is 82% consumed, but a student may still not understand what that means for tonight's dinner. Dawra Assistant closes that gap by turning the student's own numbers into a short, specific conversation:

> **Student:** "Can I spend EGP 250 on a concert tonight?"  
> **Dawra Assistant:** "Yes — you have EGP 4,900 left for 27 days, so a 250 EGP ticket leaves about EGP 172/day. That is still above your EGP 150 comfort line, but your fun budget is already at 78%. If you go, log it and skip the cinema on Friday."

Every number in that answer comes from the student's real data, not from the model's imagination. The assistant is **grounded**: it is allowed to read a small set of calculated summaries through controlled tools, and it must answer from those values.

### 6.2 What the assistant can do in the MVP

- **Explain the dashboard** — "Why is my shopping budget red?", "What does Safe to Spend Today mean?"
- **Answer affordability questions** — "Can I afford a 300 EGP trip this weekend?", "Is it safe to buy a 700 EGP jacket?"
- **Diagnose the month** — "Why did I run out so fast?", "Where is most of my money going?"
- **Coach a goal** — "How do I save for a laptop?", "How much should I put aside each month?"
- **Handle bill pressure** — "What bills are coming up?", "What happens if I pay the gym bill late?"
- **Explain trade-offs** — "If I save 1,000 EGP this month, what changes?"
- **Speak the student's language** — Arabic or English, with RTL chat support and EGP formatting.
- **Suggest a next action** — open the budget page, adjust a goal, log the expense, or review a bill.

### 6.3 What the assistant must never do

- **Never invent a number.** If a value is unavailable, it says so instead of guessing.
- **Never move money** or execute a payment. The MVP assistant is read-only.
- **Never give regulated financial advice** — no investment recommendations, loan approvals, or insurance sales.
- **Never expose another student's data.** All tool calls are scoped to the authenticated user.
- **Never ask for bank credentials, card numbers, or passwords.**
- **Never shame the student.** The tone is supportive, specific, and non-judgemental.

A short disclaimer is always visible in the chat: *"Dawra Assistant explains your budget. It is not a financial advisor."*

### 6.4 How it works technically

The assistant is a normal Laravel feature with an AI boundary — not a separate application.

1. **Chat UI** — a slide-over panel available on the dashboard and insights pages, with suggested prompt chips and a clear-history button.
2. **`AssistantService`** — builds the conversation, injects the student's locale, and orchestrates the model call.
3. **`LlmClient` contract** — a provider-agnostic interface (OpenAI, Anthropic, Gemini, or a local model). The app is not locked to one vendor.
4. **Read-only tools** — the model can request a small, fixed set of calculations:
   - `get_month_summary` — income, spent, remaining, days left, safe daily spend.
   - `get_budget_status` — per-category budget, spent, percentage, threshold.
   - `get_spending_breakdown` — category totals for the month.
   - `get_upcoming_bills` — pending and overdue bills.
   - `get_goal_progress` — target, saved, remaining, monthly pace.
   - `get_recent_transactions` — only the minimum fields needed to explain a pattern.
5. **Grounded prompt** — the system prompt defines the role, tone, language, refusal rules, and the requirement to use tool results for every factual claim.
6. **Data minimisation** — the model receives aggregated numbers and category labels, not the student's email, university, password, or full transaction history.
7. **Deterministic fallback** — the top intents ("How much can I spend today?", "Why is my budget red?", "What bills are due?", "How is my goal doing?") are answered directly from the same Laravel services if the AI provider is slow, unavailable, or over budget. The demo therefore never breaks.
8. **Safety and cost controls** — per-user rate limit (for example, 20 messages per day), request timeout, token cap, one request at a time, and an audit log of tool calls without storing sensitive content.
9. **Privacy** — chat history is scoped to the student, can be cleared from the UI, and is never used to train a model. Only aggregated data is sent to the provider.
10. **Bilingual behaviour** — the assistant replies in the interface language and understands Egyptian-Arabic phrasing and common English mixing.

### 6.5 Scope of the assistant in the MVP

**In scope:** chat panel, six read-only tools, English/Arabic, suggested prompts, grounded answers, fallback, rate limiting, disclaimer, clear history.

**Out of scope:** voice input, receipt OCR, autonomous transactions, long-term memory, regulated advice, multi-user chat, fine-tuning, and any write action without explicit confirmation.

The assistant is deliberately **narrow and reliable** rather than a general-purpose chatbot. That is what makes it useful for a financial product — and finishable for a course project.

---

## 7. The MVP we will demonstrate

The MVP is intentionally small enough to finish and strong enough to show the full value loop.

### Included in the MVP

1. **Secure student account** — register, log in, profile, university, monthly allowance, language preference.
2. **Dashboard** — allowance, spent, remaining, safe daily spend, days left, category chart, recent activity.
3. **Transactions** — add, edit, delete, filter, search, and export to CSV; income and expense types; Egyptian payment methods.
4. **Budgets** — monthly limits per category, progress bars, alert thresholds, and copy-from-last-month.
5. **Savings goals** — create goals, add or remove contributions, automatic progress and completion.
6. **Bills and reminders** — due dates, recurring bills, overdue status, mark-as-paid, automatic expense record.
7. **Insights** — personalized tips, six-month trend, daily spending chart, and the Dawra Score.
8. **Dawra Assistant** — a bilingual AI chat panel with grounded answers, suggested prompts, read-only tools, safety guardrails, and a deterministic fallback.
9. **AI planning layer** — smart category suggestions from descriptions, a personalized monthly savings plan built from income, bills, and goals, and an end-of-month spending forecast with early warnings.
10. **Gamification** — streak and achievement badges computed from real activity.
11. **Bilingual UI** — English and Arabic with RTL layout and EGP formatting.
12. **Demo account** — a realistic seeded student account so the pitch can start with a living product, not an empty screen.

### Deliberately out of scope for the MVP

- Real bank or wallet integrations (open banking, account aggregation).
- Real money movement, payments, or lending.
- Credit scoring or loan underwriting.
- Native iOS/Android apps.
- Autonomous assistant actions, regulated financial advice, voice input, and receipt OCR.
- Social features between students.

These are credible next steps, not promises for the course deadline.

---

## 8. Why this is the right problem for our team

- **It is one sentence.** A student runs out of money before the end of the month; Dawra gives her a daily plan, a saving plan, and an AI coach that explains both.
- **The user is us.** We can test the product on classmates and get honest feedback quickly.
- **The logic is real.** The app is not a collection of CRUD screens: safe-to-spend, budget alerts, recurring bills, goal completion, spending forecasts, and the score all require thoughtful business logic and a well-designed database.
- **The AI is grounded, not decorative.** The assistant uses tool calling over the app's own calculations, smart categorization assists data entry, and the savings planner turns goals into a monthly number. Every AI feature has a fallback and a hard safety boundary.
- **It fits the course stack.** Laravel + MySQL + Bootstrap + JavaScript is exactly the right toolkit for a secure, data-driven web app, and the AI layer fits behind a clean service boundary.
- **It demos beautifully.** A seeded account with a month of realistic transactions, budgets, bills, goals, and a live assistant conversation tells the story in under two minutes.
- **It has a serious side.** The same habits that help a student finish the month are the foundations of financial inclusion: visibility, planning, saving, and paying on time.

---

## 9. Value created

### For the student

- Less end-of-month stress and fewer emergency requests.
- A clear daily spending limit instead of guilt and guesswork.
- **A saving plan that fits the student's actual month** — not a generic rule of thumb.
- A visible savings path for a real goal.
- **Financial literacy at the moment of need** — the assistant explains the "why" behind the number, in the student's language.
- A habit of recording and planning that outlives the course project.

### For the ecosystem

- A youth-friendly, Arabic-first entry point into digital financial behavior.
- A practical companion for university financial-literacy programs.
- A demonstration of **AI that explains rather than decides** — the student stays in control of every pound.
- A potential bridge to future products: student savings, micro-loans, insurance, and digital onboarding — all built on a trusted record of financial behavior.

### For the course and the CBE challenge

- A working solution to a real published problem statement.
- A clear MVP with measurable behavior change.
- A safe, grounded example of how AI can support financial inclusion without taking control away from the user.
- A foundation that can be extended toward the CBE's financial inclusion goals.

---

## 10. How we will know it works

For the course MVP, success means:

- A new user can register and log their first expense in **under one minute**.
- The dashboard answers "how much can I spend today?" at a glance.
- A user can create a budget, a goal, and a bill without reading instructions.
- The demo account tells a complete month-long story in a two-minute pitch.
- Five classmates can use the app for a week without asking how to log an expense.

For the AI platform specifically:

- Smart categorization suggests the correct category for at least **80% of 50 common Egyptian transaction descriptions** (koshary, microbus, Uber, mobile recharge, etc.).
- The generated monthly savings plan is accepted or lightly adjusted by **4 out of 5 test users**.
- The spending forecast lands within **±15% of actual month-end spending** on the demo account.
- The assistant answers the top 10 expected questions using the same numbers shown on the dashboard.
- A 20-question evaluation set achieves at least **90% factually grounded answers** with no invented figures.
- It refuses regulated advice and never exposes another user's data in safety tests.
- Five test users ask at least three questions each and rate helpfulness at **4/5 or higher**.
- If the AI provider is unavailable, the fallback still answers the four core intents correctly.

Longer-term signals would include: more days logged per week, fewer budget overruns, on-time bill payments, completed savings goals, and students asking the assistant "what should I do next?" instead of abandoning the app.

---

## 11. Open questions for validation

We will ask classmates and a small group of students:

1. Do you know how much money you have left today, without opening a banking app?
2. What do you usually spend on without noticing?
3. Have you ever paid a bill late or missed a due date? What happened?
4. What would make you log an expense every day — speed, reminders, or rewards?
5. Would you prefer the app in Arabic, English, or both?
6. What is the one goal you would save for if the app made it easy?
7. Would you ask a chatbot for money help? What would you ask it first?
8. What would make you trust — or distrust — an AI assistant with your spending data?

These answers will refine categories, default budgets, notification timing, the wording of insights, and the assistant's suggested prompts.

---

## 12. One-line pitch

> **Dawra is an AI-powered money tracking and savings-planning platform that turns a student's allowance into a safe daily number, a realistic saving plan, and a coach that explains the why — in Arabic or English.**

---

## 13. Source and attribution

- Problem statements: Egypt's National FinTech Problem Statements, Financial Inclusion — Consumer Facing, Problem 17.
- Source URL: <https://fintech-egypt.com/problem-statement-consumer-facing.php>
- The exact problem statement is quoted in Section 1. The Arabic version is our own translation and is not an official CBE translation.
