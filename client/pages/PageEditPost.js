import { ClientPage } from "../../submodules/rapdv/client/elements/ClientPage.js"
import { ScriptLoader } from "../../submodules/rapdv/client/elements/ScriptLoader.js"

const MEDIUM_EDITOR_URL = new URL("../libs/medium-editor/medium-editor.min.js", import.meta.url)
const EDITED_FIELDS = ['textarea[name="description"]', 'textarea[name="content"]']

export class PageEditPost extends ClientPage {
  editors = []

  getPageId() {
    return "edit-post"
  }

  async execute() {
    await ScriptLoader.load(MEDIUM_EDITOR_URL)
    this.editors = EDITED_FIELDS.map((selector) => new window.MediumEditor(selector, {}))
  }

  onPageClose() {
    for (const editor of this.editors) {
      editor.destroy()
    }
    this.editors = []
  }
}
