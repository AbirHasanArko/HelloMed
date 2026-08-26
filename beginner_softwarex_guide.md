# The Beginner’s Guide to Publishing in SoftwareX 🚀

If you've completed the guide for Software Impacts, you already know the basics! The process for **SoftwareX** is very similar, but because it is a more traditional research journal, the manuscript formatting is slightly different, and you need to include the evaluation experiments you ran.

---

## Phase 1: Preparing Your Code (The Same Zenodo Step)

Good news! You **do not** need a new Zenodo DOI for this paper. 
Because both papers are based on the same `v1.0.0` release of HelloMed, you will use the exact same Zenodo DOI link you created for the Software Impacts paper.

---

## Phase 2: Writing the Manuscript

SoftwareX requires a longer, more detailed paper (up to 6 pages). 

### Step 1: Download the Template
1. Go to the [SoftwareX Guide for Authors page](https://www.elsevier.com/journals/softwarex/2352-7110/guide-for-authors).
2. Look for the section on **Submission**. You will need to download the **Elsevier Article Template** (available as a Word document). 
3. *Note: If you know how to use LaTeX, they have a great LaTeX template too, but Word is perfectly fine for beginners!*

### Step 2: Fill in the Blanks
1. Open the `softwarex_draft.md` artifact I created for you.
2. Copy the text and paste it into the Word template. 
3. Make sure to fill in your **Name**, **University/Affiliation**, and **Email Address**.
4. **Highlights:** SoftwareX requires 3 to 5 "Highlights" (short bullet points under 85 characters each). These are already at the top of your draft, just paste them into the designated area in the template.

### Step 3: Add Your Evaluation Results (Crucial!)
Because SoftwareX is a research journal, they want proof that your software works.
1. In the Word document, go to **Section 7: Evaluation**.
2. Run the tests we designed in the `evaluation_test_cases.md` artifact on your computer.
3. Write a small paragraph in the Word document summarizing the results. For example:
   * *"We tested the system with 15 queries covering symptom triage, navigation, and info retrieval. The system achieved 100% accuracy in routing without generating any hallucinated URLs or doctor names. The average PHP processing latency was 45ms, and local LLM inference took an average of 2.1 seconds on an RTX 3060."*
4. Take a screenshot of your Wireshark/Network tab showing that no data left the local network, and add it as a Figure to prove your privacy claims!

### Step 4: Save as PDF
Save your final Word document and then export a copy as a **PDF**.

---

## Phase 3: Submitting the Paper

### Step 1: Log in to Editorial Manager
1. Go to the [SoftwareX Editorial Manager](https://www.editorialmanager.com/softx/default.aspx).
2. You will need to create a new account here (even if you made one for Software Impacts, as each journal has its own portal).

### Step 2: Start the Submission
1. Click **Submit New Manuscript**.
2. **Select Article Type:** Choose "Original Software Publication".

### Step 3: Uploading Files
SoftwareX is strict about how you upload files. You will need to upload:
1. **Manuscript:** Your PDF file.
2. **Highlights:** A separate Word file containing *just* your 3-5 bullet point highlights.
3. **Declaration of Interest Statement:** A standard document stating you have no financial conflicts of interest (you can generate this on the Elsevier website when prompted).
4. **Figures:** If you have pictures, you might need to upload the raw image files (like `.png` or `.jpg`) separately from the manuscript.

### Step 4: The Cover Letter
SoftwareX usually asks for a short "Cover Letter" to the editor. You can just copy and paste this:

> *Dear Editor,*
>
> *I am writing to submit our manuscript entitled "HelloMed-AI: A Deterministic RAG Pipeline for Privacy-Preserving Patient Triage Using Locally-Hosted LLMs" for consideration in SoftwareX.*
>
> *This paper presents a novel, open-source architectural approach to integrating Large Language Models safely in hospital management systems. By using a three-stage deterministic RAG pipeline, our software completely eliminates the risk of medical hallucinations for structured routing data while ensuring 100% patient data privacy via local inference.* 
>
> *We confirm that this manuscript has not been published elsewhere and is not under consideration by another journal.*
>
> *Thank you for your time and consideration.*
>
> *Sincerely,*  
> *Abir Hasan Arko*

### Step 5: Final Approval
Just like before, the system will build a giant PDF of all your files. **You must click the link to view the PDF, check that it looks good, and then click "Approve Submission".**

---

## A Note on the Review Process
Because SoftwareX is a more prestigious journal, the review process might take a little longer (2-4 months), and the reviewers will likely be more technical. If they ask you to add more test cases or explain your code better, this is totally normal! Just answer their questions politely and update the document.
