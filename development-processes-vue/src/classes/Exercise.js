export default class Exercise {
  /**
   * @param {string} name
   * @param {string} progressState
   * @param {?number} theoreticalStartDate
   *
   * @returns {Exercise}
   */
  constructor(name, progressState, theoreticalStartDate) {
    this.name = name;
    this.progressState = progressState;
    this.theoreticalStartDate = theoreticalStartDate;
  }
}
