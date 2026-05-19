export default function formValidation() {

  const validate = (form) => {
    const errs = {};

    if (!form.name) errs.name = ['Название обязательно!'];
    else if (form.name.length > 255) errs.name = ['Слишком длинное название'];

    if (form.price === '' || form.price === null) errs.price = ['Цена обязательна'];
    else if (Number(form.price) < 0) errs.price = ['Отрицательная цена'];

    if (!form.category_id) errs.category_id = ['Выберите категорию'];

    return Object.keys(errs).length ? errs : null;
  };

  return { validate };
}