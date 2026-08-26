# The Beginner’s Guide to Publishing Your First Paper 🎓

Welcome to the world of academic publishing! Publishing your first software paper might seem intimidating with all the academic jargon, but it is actually just a step-by-step process. 

Since you have built an amazing project (HelloMed) and we have already prepared the code, you are already halfway there. We will start with the **Software Impacts** paper first because it is shorter (~3 pages) and much easier for beginners.

Follow this guide step-by-step. Don't worry about step 3 until you finish step 1!

---

## Phase 1: Getting Your Code Ready (The "Zenodo" Step)

Academic journals need a permanent link to your code that will *never* break, even if GitHub goes down or you delete your account. We use a service called **Zenodo** to generate a DOI (Digital Object Identifier) for this.

### Step 1: Create a Zenodo Account
1. Go to [Zenodo.org](https://zenodo.org/) and sign up.
2. The easiest way is to click **Log in with GitHub**.

### Step 2: Link GitHub to Zenodo
1. In Zenodo, click on your profile at the top right and go to **GitHub**.
2. You will see a list of your GitHub repositories. Find `AbirHasanArko/HelloMed`.
3. Flip the switch next to it to **ON**. (This tells Zenodo to watch your repository).

### Step 3: Create a "Release" on GitHub
1. Go to your HelloMed repository on GitHub.com.
2. On the right side, find the **Releases** section and click **Create a new release**.
3. Click **Choose a tag** and type `v1.0.0`, then click "Create new tag: v1.0.0 on publish".
4. For the Release Title, type: `HelloMed v1.0.0 - Initial Publication Release`.
5. Click the green **Publish release** button.

### Step 4: Get Your DOI
1. Go back to Zenodo and refresh the GitHub page.
2. Zenodo will see your new GitHub release and automatically archive it. 
3. Click on the Zenodo badge that appears. It will give you a permanent link (it looks like `10.5281/zenodo.1234567`). 
4. **Copy this DOI link.** You will need it for the paper!

---

## Phase 2: Writing the Manuscript

Now we need to format the draft we wrote into a document that the journal accepts.

### Step 1: Download the Template
1. The journal requires a specific Word document template. 
2. Go to the [Software Impacts Journal Page](https://www.sciencedirect.com/journal/software-impacts).
3. Look for the "Guide for Authors" and download the **Original Software Publication (OSP) Template** (it will be a Microsoft Word `.doc` or `.docx` file).

### Step 2: Fill in the Blanks
1. Open the Word template. You will see it has specific sections (Title, Authors, Abstract, etc.) with italicized instructions.
2. Open the `software_impacts_draft.md` artifact I created for you earlier.
3. **Copy and paste** the text from my draft into the matching sections of the Word template.
4. Update the **Code Metadata** table in the Word doc. Make sure to paste your **Zenodo DOI** into the "Permanent link to reproducible capsule" row.
5. Add your full name and university/affiliation at the top.
6. Delete any italicized instruction text left over from the template.

### Step 3: Add Pictures (Figures)
Reviewers love pictures! 
1. Take 2-3 nice screenshots of HelloMed running on your computer.
   - *Suggestion 1:* The AI Chat widget.
   - *Suggestion 2:* The Disease Outbreak Map.
2. Paste them into the "Illustrative Examples" section of the Word document. 
3. Add a small caption below each picture (e.g., *Figure 1: The AI Health Assistant interface.*).

### Step 4: Save as PDF
Save your final Word document. Then, save a copy as a **PDF**. You will need this for the submission.

---

## Phase 3: Submitting the Paper

Now you send the paper to the journal!

### Step 1: Make an Elsevier Account
1. Go to the [Software Impacts submission site](https://www.editorialmanager.com/simpac/default2.aspx) (Editorial Manager).
2. Click **Register Now** and create your author account.

### Step 2: Start the Submission
1. Log in and click **Submit New Manuscript**.
2. **Select Article Type:** Choose "Original Software Publication".
3. **Upload Files:** Upload your PDF manuscript. The system might also ask for your original Word document and your image files separately. Follow the prompts.

### Step 3: Fill in the Details
The website will ask you to copy/paste things like your Title, Abstract, and Authors directly into web forms. Just copy them from your Word document.

### Step 4: Declarations
You will be asked to click a few checkboxes:
- **Conflict of Interest:** You will declare "None" (unless you are being paid by a company to write this).
- **Funding:** State if your university paid for this, or leave blank if it's an independent project.

### Step 5: Final Approval
1. The system will generate a single PDF combining everything you uploaded. 
2. **You must open this PDF, read it, and click "Approve".** 
3. Until you click Approve, the paper is not submitted!

---

## What Happens Next? (The Review Process)

Once you click submit, here is what happens:

1. **With Editor (1-2 weeks):** An editor looks at your paper to make sure it fits the journal.
2. **Under Review (1-3 months):** The editor sends your paper to 2-3 other scientists (Reviewers). They will read your paper and try to run your software.
3. **Decision Time:** You will get an email with one of these results:
   - *Accept:* Yay! You are published.
   - *Minor Revisions:* They liked it, but want you to fix a few typos or clarify a sentence. (Very common).
   - *Major Revisions:* They want you to add a new feature or rewrite a section. (Also common, don't get discouraged!)
   - *Reject:* They felt it didn't fit the journal. (If this happens, we just submit it to a different journal!).

If they ask for revisions, you simply make the changes in your Word document and resubmit it.

> [!TIP]
> **A note on costs:** *Software Impacts* is an Open Access journal, meaning they charge an Article Processing Charge (APC) of around $500-$800 USD if accepted. However, Elsevier offers **50-100% fee waivers** for authors from developing countries (like Bangladesh). When your paper is accepted, you will have the option to request this waiver!

Take it one step at a time, starting with Phase 1. You've got this! Let me know if you get stuck on any specific step.
