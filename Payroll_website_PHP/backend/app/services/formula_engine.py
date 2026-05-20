import re
import ast
import operator
from datetime import datetime
from app.extensions import db
from app.models.salary_component import SalaryComponent, SalaryComponentDependency
from app.models.tax import PTRate, TDSSlab


class FormulaEngine:
    SAFE_FUNCTIONS = {
        'min': min,
        'max': max,
        'round': round,
        'abs': abs,
        'floor': lambda x: int(x),
        'ceil': lambda x: int(x) + (1 if x != int(x) else 0),
    }
    
    SAFE_OPERATORS = {
        ast.Add: operator.add,
        ast.Sub: operator.sub,
        ast.Mult: operator.mul,
        ast.Div: operator.truediv,
        ast.Mod: operator.mod,
        ast.Pow: operator.pow,
        ast.USub: operator.neg,
        ast.UAdd: operator.pos,
    }
    
    COMPARISON_OPERATORS = {
        ast.Eq: operator.eq,
        ast.NotEq: operator.ne,
        ast.Lt: operator.lt,
        ast.LtE: operator.le,
        ast.Gt: operator.gt,
        ast.GtE: operator.ge,
    }
    
    def __init__(self):
        self.variables = {}
    
    def evaluate_formula(self, formula, variables, state=None):
        if state is None:
            state = {}
        
        self.variables = variables.copy()
        
        try:
            cleaned_formula = self._preprocess_formula(formula)
            tree = ast.parse(cleaned_formula, mode='eval')
            result = self._eval_node(tree.body, state)
            return round(float(result), 2)
        except Exception as e:
            raise ValueError(f"Formula evaluation error: {str(e)}")
    
    def _preprocess_formula(self, formula):
        formula = formula.replace('MIN(', 'min(')
        formula = formula.replace('MAX(', 'max(')
        formula = formula.replace('ROUND(', 'round(')
        formula = formula.replace('ABS(', 'abs(')
        formula = formula.replace('FLOOR(', 'floor(')
        formula = formula.replace('CEIL(', 'ceil(')
        
        if formula.startswith('IF('):
            formula = self._convert_if_to_ternary(formula)
        
        if formula.startswith('CALCULATE_TDS('):
            return self._calculate_tds_placeholder(formula)
        
        if formula.startswith('CALCULATE_PT('):
            return self._calculate_pt_placeholder(formula)
        
        return formula
    
    def _convert_if_to_ternary(self, formula):
        match = re.match(r'IF\((.+?),\s*(.+?),\s*(.+)\)', formula, re.DOTALL)
        if match:
            condition = match.group(1).strip()
            true_val = match.group(2).strip()
            false_val = match.group(3).strip()
            condition = self._convert_condition(condition)
            return f"({true_val} if {condition} else {false_val})"
        return formula
    
    def _convert_condition(self, condition):
        condition = condition.replace('==', '==')
        condition = condition.replace('!=', '!=')
        condition = condition.replace('&&', ' and ')
        condition = condition.replace('||', ' or ')
        condition = condition.replace('!', ' not ')
        
        string_match = re.search(r'(\w+)\s*==\s*["\']([^"\']+)["\']', condition)
        if string_match:
            var_name = string_match.group(1)
            str_value = string_match.group(2)
            condition = f"str({var_name}) == '{str_value}'"
        
        return condition
    
    def _eval_node(self, node, state):
        if isinstance(node, ast.Expression):
            return self._eval_node(node.body, state)
        
        if isinstance(node, ast.Num):
            return node.n
        
        if isinstance(node, ast.Constant):
            return node.value
        
        if isinstance(node, ast.Name):
            return self._get_variable(node.id)
        
        if isinstance(node, ast.BinOp):
            left = self._eval_node(node.left, state)
            right = self._eval_node(node.right, state)
            op_type = type(node.op)
            
            if op_type == ast.Div and right == 0:
                raise ValueError("Division by zero")
            
            if op_type in self.SAFE_OPERATORS:
                return self.SAFE_OPERATORS[op_type](left, right)
            
            raise ValueError(f"Unsupported operator: {op_type}")
        
        if isinstance(node, ast.UnaryOp):
            operand = self._eval_node(node.operand, state)
            op_type = type(node.op)
            if op_type in self.SAFE_OPERATORS:
                return self.SAFE_OPERATORS[op_type](operand)
            raise ValueError(f"Unsupported unary operator: {op_type}")
        
        if isinstance(node, ast.Call):
            return self._eval_call(node, state)
        
        if isinstance(node, ast.IfExp):
            test = self._eval_node(node.test, state)
            if test:
                return self._eval_node(node.body, state)
            else:
                return self._eval_node(node.orelse, state)
        
        if isinstance(node, ast.Compare):
            return self._eval_compare(node, state)
        
        if isinstance(node, ast.BoolOp):
            return self._eval_bool_op(node, state)
        
        if isinstance(node, ast.Str):
            return node.s
        
        raise ValueError(f"Unsupported AST node: {type(node)}")
    
    def _eval_call(self, node, state):
        func_name = node.func.id.lower() if isinstance(node.func, ast.Name) else None
        
        if func_name in self.SAFE_FUNCTIONS:
            args = [self._eval_node(arg, state) for arg in node.args]
            return self.SAFE_FUNCTIONS[func_name](*args)
        
        raise ValueError(f"Unknown function: {func_name}")
    
    def _eval_compare(self, node, state):
        left = self._eval_node(node.left, state)
        
        for i, (op, comparator) in enumerate(zip(node.ops, node.comparators)):
            right = self._eval_node(comparator, state)
            op_type = type(op)
            
            if op_type in self.COMPARISON_OPERATORS:
                result = self.COMPARISON_OPERATORS[op_type](left, right)
            elif op_type == ast.In:
                result = left in right
            elif op_type == ast.NotIn:
                result = left not in right
            else:
                raise ValueError(f"Unsupported comparison: {op_type}")
            
            if not result:
                return False
            
            left = right
        
        return True
    
    def _eval_bool_op(self, node, state):
        values = [self._eval_node(v, state) for v in node.values]
        
        if isinstance(node.op, ast.And):
            return all(values)
        elif isinstance(node.op, ast.Or):
            return any(values)
        
        raise ValueError(f"Unsupported boolean operator: {type(node.op)}")
    
    def _get_variable(self, name):
        if name in self.variables:
            return self.variables[name]
        raise ValueError(f"Undefined variable: {name}")
    
    def _calculate_tds_placeholder(self, formula):
        return "0"
    
    def _calculate_pt_placeholder(self, formula):
        return "0"
    
    def validate_formula(self, formula):
        try:
            cleaned = self._preprocess_formula(formula)
            tree = ast.parse(cleaned, mode='eval')
            self._validate_tree(tree.body)
            return True, None
        except SyntaxError as e:
            return False, f"Syntax error: {str(e)}"
        except Exception as e:
            return False, f"Validation error: {str(e)}"
    
    def _validate_tree(self, node):
        if isinstance(node, ast.Expression):
            self._validate_tree(node.body)
            return
        
        if isinstance(node, (ast.Num, ast.Constant, ast.Str)):
            return
        
        if isinstance(node, ast.Name):
            return
        
        if isinstance(node, ast.BinOp):
            self._validate_tree(node.left)
            self._validate_tree(node.right)
            return
        
        if isinstance(node, ast.UnaryOp):
            self._validate_tree(node.operand)
            return
        
        if isinstance(node, ast.Call):
            func_name = node.func.id.lower() if isinstance(node.func, ast.Name) else None
            if func_name and func_name not in self.SAFE_FUNCTIONS:
                raise ValueError(f"Unknown function: {func_name}")
            for arg in node.args:
                self._validate_tree(arg)
            return
        
        if isinstance(node, ast.IfExp):
            self._validate_tree(node.test)
            self._validate_tree(node.body)
            self._validate_tree(node.orelse)
            return
        
        if isinstance(node, ast.Compare):
            self._validate_tree(node.left)
            for comp in node.comparators:
                self._validate_tree(comp)
            return
        
        if isinstance(node, ast.BoolOp):
            for v in node.values:
                self._validate_tree(v)
            return
        
        raise ValueError(f"Unsupported expression: {type(node)}")
    
    def detect_dependencies(self, formula):
        dependencies = set()
        known_variables = {
            'CTC', 'GROSS', 'DAYS_WORKED', 'DAYS_IN_MONTH',
            'state', 'ANNUAL_GROSS', 'regime', 'LOAN_EMI',
            'TOTAL_DEDUCTIONS', 'TOTAL_EARNINGS', 'NET'
        }
        
        cleaned = self._preprocess_formula(formula)
        
        tree = ast.parse(cleaned, mode='eval')
        for node in ast.walk(tree):
            if isinstance(node, ast.Name) and node.id not in known_variables and node.id.lower() not in self.SAFE_FUNCTIONS:
                dependencies.add(node.id)
        
        return dependencies
    
    def topological_sort(self, components):
        graph = {}
        component_map = {}
        
        for comp in components:
            component_map[comp['id']] = comp
            graph[comp['id']] = set()
        
        for comp in components:
            if comp.get('dependencies'):
                for dep_id in comp['dependencies']:
                    if dep_id in graph:
                        graph[comp['id']].add(dep_id)
        
        visited = set()
        temp_visited = set()
        result = []
        
        def visit(node_id):
            if node_id in temp_visited:
                raise ValueError(f"Circular dependency detected involving component {node_id}")
            if node_id in visited:
                return
            
            temp_visited.add(node_id)
            
            for dep_id in graph.get(node_id, set()):
                visit(dep_id)
            
            temp_visited.remove(node_id)
            visited.add(node_id)
            result.append(node_id)
        
        for comp_id in graph:
            if comp_id not in visited:
                visit(comp_id)
        
        return [component_map[cid] for cid in result]
    
    def calculate_payroll(self, company_id, employee_id, ctc, month, year, state='Maharashtra'):
        components = SalaryComponent.query.filter_by(
            company_id=company_id,
            is_active=True
        ).order_by(SalaryComponent.sequence_order).all()
        
        component_list = [c.to_dict() for c in components]
        
        sorted_components = self.topological_sort(component_list)
        
        working_days = self._get_working_days(month, year)
        
        computed_values = {}
        computed_values['CTC'] = ctc / 12
        computed_values['DAYS_WORKED'] = working_days
        computed_values['DAYS_IN_MONTH'] = working_days
        computed_values['state'] = state
        
        formulas_used = {}
        
        for comp in sorted_components:
            formula = comp['formula']
            
            for var_name, var_value in computed_values.items():
                if isinstance(var_value, str):
                    formula = formula.replace(var_name, f"'{var_value}'")
                else:
                    formula = re.sub(r'\b' + var_name + r'\b', str(var_value), formula)
            
            try:
                cleaned = self._preprocess_formula(formula)
                tree = ast.parse(cleaned, mode='eval')
                self.variables = computed_values.copy()
                value = self._eval_node(tree.body, {})
                value = round(float(value), 2)
                
                computed_values[comp['code']] = value
                formulas_used[comp['code']] = comp['formula']
                
            except Exception as e:
                computed_values[comp['code']] = 0
                formulas_used[comp['code']] = f"ERROR: {str(e)}"
        
        gross = sum(v for k, v in computed_values.items() 
                   if any(c['code'] == k and c['type'] == 'earning' for c in sorted_components))
        
        deductions = sum(v for k, v in computed_values.items() 
                        if any(c['code'] == k and c['type'] == 'deduction' for c in sorted_components))
        
        computed_values['GROSS'] = gross
        computed_values['TOTAL_EARNINGS'] = gross
        computed_values['TOTAL_DEDUCTIONS'] = deductions
        computed_values['NET'] = gross - deductions
        
        earnings = {c['code']: computed_values.get(c['code'], 0) 
                   for c in sorted_components if c['type'] == 'earning'}
        
        deductions_detail = {c['code']: computed_values.get(c['code'], 0) 
                            for c in sorted_components if c['type'] == 'deduction'}
        
        return {
            'gross_salary': round(gross, 2),
            'total_earnings': round(gross, 2),
            'total_deductions': round(deductions, 2),
            'net_salary': round(gross - deductions, 2),
            'earnings': earnings,
            'deductions': deductions_detail,
            'formulas_used': formulas_used,
            'all_values': {k: v for k, v in computed_values.items() if isinstance(v, (int, float))}
        }
    
    def _get_working_days(self, month, year):
        import calendar
        total_days = calendar.monthrange(year, month)[1]
        sundays = 0
        for day in range(1, total_days + 1):
            if datetime(year, month, day).weekday() == 6:
                sundays += 1
        return total_days - sundays


formula_engine = FormulaEngine()
