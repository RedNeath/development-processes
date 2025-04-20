export default class DetailedModule {
  /**
   * @param {string} name
   * @param {string} image
   * @param {*[]} exercises
   *
   * @returns {DetailedModule}
   */
  constructor(name, image, exercises) {
    this.name = name;
    this.image = image;
    this.exercises = exercises;
  }
}
