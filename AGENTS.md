### Coding style
- Every file needs to have name in PascalCase and be a class
- All code should be writted in an object-oriented way, and all functions should be methods of a class
- Don't use variables with single letter names, except for loop counters or common helper patterns like translations. Use descriptive names for variables and functions.
- Don't use magic numbers, use constants with descriptive names instead.
- No callback hell, use async/await instead of callbacks or promises
- Use code comments only where absolutely necessary. In all cases, try to document code by using clear, descriptive names.
- Keep your code as simple as possible

### UI
- Use alerts only for flash messages shown after an action. Never put a permanent alert on a page; show lasting state as a badge or plain text instead.

### Commits
- Write commit messages as a single short sentence in past tense, with at most 8 words, like "Added page deletion to the converter"
- Don't add Co-Authored-By or any other trailers to commit messages
