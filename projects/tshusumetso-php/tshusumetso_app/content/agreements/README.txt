AGREEMENT WORDING

These two files hold the wording of the agreements clients sign in the portal:

  mutual-nda.txt            Mutual non-disclosure agreement
  non-circumvention.txt     Non-circumvention agreement

Have your attorney approve both before the portal goes live, and again after any change.

How the files work
- Each file is plain text. A line that starts with a number and a full stop ("1. Purpose") becomes a heading.
- Words in double curly brackets are filled in for each client when the agreement is shown and signed:

    {{reference}}                 the agreement's own reference, unique to this client
    {{provider_name}}             Tshusumetso's registered name        (content/company.php)
    {{provider_registration}}     Tshusumetso's registration number   (content/company.php)
    {{provider_address}}          Tshusumetso's address               (content/company.php)
    {{client_name}}               the client's registered legal name  (from the client's onboarding pack)
    {{client_registration}}       the client's registration number    (from the client's onboarding pack)
    {{client_address}}            the client's registered address     (from the client's onboarding pack)
    {{purpose}}                   the purpose of this engagement      (set by staff on the client file)
    {{term_months}}               term of the agreement in months     (set by staff on the client file)
    {{confidentiality_years}}     years confidentiality survives      (set by staff on the client file)
    {{non_circumvention_months}}  non-circumvention period in months  (set by staff on the client file)

- Each signed agreement is stored with the exact words the client saw, a SHA-256 fingerprint of those words and the
  version of this file, so later edits here never change an agreement that is already signed.
